<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\StudyAiMessage;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class StudyAiAssistantService
{
    public function enrolledTopics(User $user): Collection
    {
        return Topic::query()
            ->select('topics.id', 'topics.title', 'topics.description', 'topics.organization_id', 'topics.created_by')
            ->whereHas('enrollments', fn ($query) => $query->where('user_id', $user->id))
            ->with([
                'chapters' => fn ($query) => $query->select('id', 'topic_id', 'title', 'description', 'sort_order')->with([
                    'modules' => fn ($moduleQuery) => $moduleQuery->select('id', 'chapter_id', 'title', 'content', 'content_type', 'sort_order'),
                ]),
            ])
            ->orderBy('title')
            ->get();
    }

    public function topicForUser(User $user, int $topicId): ?Topic
    {
        return $this->enrolledTopics($user)->firstWhere('id', $topicId);
    }

    public function history(User $user, int $topicId): Collection
    {
        return StudyAiMessage::query()
            ->where('user_id', $user->id)
            ->where('topic_id', $topicId)
            ->latest('id')
            ->take(20)
            ->get()
            ->reverse()
            ->values();
    }

    public function send(User $user, Topic $topic, string $message, Collection $history): array
    {
        $context = $this->topicContext($topic);
        $message = trim($message);

        if (! $this->isInScope($message, $topic, $context)) {
            return [
                'allowed' => false,
                'reply' => $this->refusalMessage($topic),
            ];
        }

        $messages = array_merge(
            [
                [
                    'role' => 'system',
                    'content' => $this->systemPrompt($topic, $context),
                ],
            ],
            $this->historyMessages($history),
            [
                [
                    'role' => 'user',
                    'content' => $message,
                ],
            ]
        );

        $reply = $this->ollamaChat($messages);

        if ($reply === '') {
            return [
                'allowed' => false,
                'reply' => $this->refusalMessage($topic, 'I could not generate a safe answer right now. Please ask another study question from this topic.'),
            ];
        }

        if (! $this->isResponseInScope($reply, $topic, $context)) {
            return [
                'allowed' => false,
                'reply' => $this->refusalMessage($topic),
            ];
        }

        return [
            'allowed' => true,
            'reply' => trim($reply),
        ];
    }

    private function topicContext(Topic $topic): string
    {
        $topic->loadMissing([
            'chapters' => fn ($query) => $query->with('modules'),
        ]);

        $lines = collect([
            "Topic: {$topic->title}",
            $topic->description ? 'Topic summary: '.$topic->description : null,
        ])->filter()->values();

        foreach ($topic->chapters as $chapter) {
            $lines->push("Chapter: {$chapter->title}");

            if ($chapter->description) {
                $lines->push('Chapter summary: '.$chapter->description);
            }

            foreach ($chapter->modules as $module) {
                $lines->push("Module: {$module->title}");

                $content = trim(strip_tags((string) ($module->content ?? '')));
                if ($content !== '') {
                    $lines->push('Module notes: '.Str::limit($content, 350, ''));
                }
            }
        }

        return $lines->implode("\n");
    }

    private function systemPrompt(Topic $topic, string $context): string
    {
        return implode("\n\n", [
            'You are an LMS study assistant for one enrolled topic only.',
            'You must help with explanations, summaries, examples, revision questions, and study planning only for the topic context provided below.',
            'You must not answer anything unrelated to this topic or to studies.',
            'If the user asks about anything outside the topic scope, refuse briefly and redirect them back to the enrolled topic.',
            'Do not discuss personal matters, general chit-chat, entertainment, politics, finance, coding, or any unrelated topic.',
            'Keep the answer concise, helpful, and strictly within the topic scope.',
            'Topic context:',
            $context,
        ]);
    }

    private function historyMessages(Collection $history): array
    {
        return $history->map(function (StudyAiMessage $message) {
            return [
                'role' => $message->role,
                'content' => $message->body,
            ];
        })->all();
    }

    private function isInScope(string $message, Topic $topic, string $context): bool
    {
        if ($this->containsGeneralStudyIntent($message, $topic, $context)) {
            return true;
        }

        return $this->classifyScope($message, $topic, $context);
    }

    private function isResponseInScope(string $reply, Topic $topic, string $context): bool
    {
        return $this->classifyScope($reply, $topic, $context);
    }

    private function classifyScope(string $text, Topic $topic, string $context): bool
    {
        $payload = [
            'model' => config('services.ollama.model', 'phi4-mini'),
            'messages' => [
                [
                    'role' => 'system',
                    'content' => implode("\n", [
                        'You are a strict scope classifier.',
                        'Return only JSON in the form {"allowed":true|false,"reason":"..."}.',
                        'allowed must be true only when the text is clearly about the provided topic context and study help.',
                        'allowed must be false for any unrelated, personal, or non-study content.',
                    ]),
                ],
                [
                    'role' => 'user',
                    'content' => json_encode([
                        'topic' => $topic->title,
                        'context' => $context,
                        'text' => $text,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ],
            ],
            'stream' => false,
            'options' => [
                'temperature' => 0,
            ],
        ];

        try {
            $response = Http::timeout(30)
                ->baseUrl(rtrim(config('services.ollama.url', 'http://127.0.0.1:11434'), '/'))
                ->post('/api/chat', $payload)
                ->throw();

            $content = (string) data_get($response->json(), 'message.content', '');
            $json = $this->extractJson($content);

            if (! $json) {
                return false;
            }

            return (bool) data_get($json, 'allowed', false);
        } catch (Throwable) {
            return false;
        }
    }

    private function ollamaChat(array $messages): string
    {
        $payload = [
            'model' => config('services.ollama.model', 'phi4-mini'),
            'messages' => $messages,
            'stream' => false,
            'options' => [
                'temperature' => 0.2,
            ],
        ];

        try {
            $response = Http::timeout(45)
                ->baseUrl(rtrim(config('services.ollama.url', 'http://127.0.0.1:11434'), '/'))
                ->post('/api/chat', $payload)
                ->throw();

            return trim((string) data_get($response->json(), 'message.content', ''));
        } catch (Throwable) {
            return '';
        }
    }

    private function extractJson(string $content): ?array
    {
        $content = trim($content);

        if ($content === '') {
            return null;
        }

        $decoded = json_decode($content, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $content, $matches)) {
            $decoded = json_decode($matches[0], true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    private function refusalMessage(Topic $topic, ?string $override = null): string
    {
        return $override ?: "I can only help with study questions related to \"{$topic->title}\" and the course materials in this enrolled topic.";
    }

    private function containsGeneralStudyIntent(string $message, Topic $topic, string $context): bool
    {
        $needle = Str::lower($message);
        $keywords = collect([
            $topic->title,
            $topic->description,
        ]);

        foreach ($topic->chapters as $chapter) {
            $keywords->push($chapter->title, $chapter->description);

            foreach ($chapter->modules as $module) {
                $keywords->push($module->title, $module->content);
            }
        }

        $keywords = $keywords
            ->filter()
            ->flatMap(function ($value) {
                $parts = preg_split('/\s+/', Str::lower(strip_tags((string) $value)));

                return array_filter($parts, fn ($part) => mb_strlen($part) > 4);
            })
            ->unique()
            ->take(60);

        foreach ($keywords as $keyword) {
            if (str_contains($needle, $keyword)) {
                return true;
            }
        }

        $studyTerms = [
            'define',
            'explain',
            'summary',
            'summarize',
            'example',
            'examples',
            'quiz',
            'question',
            'questions',
            'revision',
            'revise',
            'practice',
            'learn',
            'concept',
            'concepts',
            'chapter',
            'module',
            'topic',
            'lesson',
            'homework',
        ];

        foreach ($studyTerms as $term) {
            if (str_contains($needle, $term)) {
                return true;
            }
        }

        return false;
    }
}
