<?php

namespace App\Http\Controllers;

use App\Models\StudyAiMessage;
use App\Services\StudyAiAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudyAiChatController extends Controller
{
    public function index(Request $request, StudyAiAssistantService $assistant): View|JsonResponse
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $user = auth()->user();
        $topics = $assistant->enrolledTopics($user);
        $topicId = (int) $request->query('topic_id', $topics->first()?->id ?? 0);
        $topic = $assistant->topicForUser($user, $topicId) ?? $topics->first();
        $topicsPayload = $topics->map(fn ($topicItem) => $this->topicPayload($topicItem))->values();
        $topicPayload = $topic ? $this->topicPayload($topic) : null;

        $messages = collect();
        if ($topic) {
            $messages = $assistant->history($user, $topic->id)->map(fn (StudyAiMessage $message) => $this->messagePayload($message));
        }

        if ($request->expectsJson()) {
            return response()->json([
                'topics' => $topicsPayload,
                'topic' => $topicPayload,
                'messages' => $messages->values(),
            ]);
        }

        return view('study-ai.index', [
            'topics' => $topicsPayload,
            'topic' => $topicPayload,
            'messages' => $messages->values(),
        ]);
    }

    public function store(Request $request, StudyAiAssistantService $assistant): RedirectResponse|JsonResponse
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $user = auth()->user();

        $data = $request->validate([
            'topic_id' => ['required', 'integer'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $topic = $assistant->topicForUser($user, (int) $data['topic_id']);
        abort_unless($topic !== null, 403);

        $history = $assistant->history($user, $topic->id);
        $reply = $assistant->send($user, $topic, $data['message'], $history);

        $userMessage = StudyAiMessage::create([
            'user_id' => $user->id,
            'topic_id' => $topic->id,
            'role' => 'user',
            'body' => trim($data['message']),
        ]);

        $assistantMessage = StudyAiMessage::create([
            'user_id' => $user->id,
            'topic_id' => $topic->id,
            'role' => 'assistant',
            'body' => $reply['reply'],
        ]);

        if ($reply['allowed']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'allowed' => true,
                    'topic' => $this->topicPayload($topic),
                    'user_message' => $this->messagePayload($userMessage),
                    'assistant_message' => $this->messagePayload($assistantMessage),
                ]);
            }

            return redirect()
                ->route('study-ai.index', ['topic_id' => $topic->id])
                ->with('success', 'Study answer generated successfully.');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'allowed' => false,
                'topic' => $this->topicPayload($topic),
                'user_message' => $this->messagePayload($userMessage),
                'assistant_message' => $this->messagePayload($assistantMessage),
                'error' => $reply['reply'],
            ], 422);
        }

        return redirect()
            ->route('study-ai.index', ['topic_id' => $topic->id])
            ->with('error', $reply['reply']);
    }

    public function clear(Request $request, StudyAiAssistantService $assistant): RedirectResponse|JsonResponse
    {
        abort_unless(auth()->user()->isLearner(), 403);

        $user = auth()->user();

        $data = $request->validate([
            'topic_id' => ['required', 'integer'],
        ]);

        $topic = $assistant->topicForUser($user, (int) $data['topic_id']);
        abort_unless($topic !== null, 403);

        StudyAiMessage::query()
            ->where('user_id', $user->id)
            ->where('topic_id', $topic->id)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'cleared' => true,
                'topic' => $this->topicPayload($topic),
                'messages' => [],
            ]);
        }

        return redirect()
            ->route('study-ai.index', ['topic_id' => $topic->id])
            ->with('success', 'Study chat cleared.');
    }

    private function topicPayload($topic): array
    {
        return [
            'id' => $topic->id,
            'title' => $topic->title,
            'description' => $topic->description,
            'chapter_count' => $topic->chapters->count(),
            'module_count' => $topic->chapters->sum(fn ($chapter) => $chapter->modules->count()),
        ];
    }

    private function messagePayload(StudyAiMessage $message): array
    {
        return [
            'id' => $message->id,
            'role' => $message->role,
            'body' => $message->body,
            'rendered_body' => Str::markdown($message->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
            'created_at' => optional($message->created_at)->toIso8601String(),
            'created_label' => optional($message->created_at)->format('d M Y, h:i A'),
        ];
    }
}
