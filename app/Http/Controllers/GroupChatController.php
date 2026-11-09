<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMessage;
use App\Models\Organization;
use App\Services\ChatContentScanService;
use App\Services\GroupChatReadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GroupChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $groupIds = app(GroupChatReadService::class)->accessibleGroups($user);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'organization_id' => ['nullable', 'integer'],
            'group_id' => ['nullable', 'integer'],
        ]);

        $groups = Group::query()
            ->whereIn('id', $groupIds)
            ->when($user->isSuperAdmin() && ! empty($filters['organization_id']), fn ($query) => $query->where('organization_id', $filters['organization_id']))
            ->when(! empty($filters['group_id']), fn ($query) => $query->whereKey($filters['group_id']))
            ->when(! empty($filters['search']), fn ($query) => $query->where('name', 'like', '%'.trim($filters['search']).'%'))
            ->with([
                'organization:id,name',
                'latestMessage.sender:id,name',
            ])
            ->withCount('messages')
            ->get()
            ->sortByDesc(fn (Group $group) => optional($group->latestMessage?->created_at)->timestamp ?? optional($group->updated_at)->timestamp ?? optional($group->created_at)->timestamp ?? 0)
            ->values();

        $organizations = $user->isSuperAdmin()
            ? Organization::query()->orderBy('name')->get(['id', 'name'])
            : collect();
        $filterGroups = Group::query()
            ->whereIn('id', $groupIds)
            ->when($user->isSuperAdmin() && ! empty($filters['organization_id']), fn ($query) => $query->where('organization_id', $filters['organization_id']))
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('chats.index', compact('groups', 'organizations', 'filterGroups'));
    }

    public function show(Request $request, Group $group): View|JsonResponse
    {
        $this->authorizeGroup($group);
        app(GroupChatReadService::class)->markRead(auth()->user(), $group);

        $group->load([
            'organization:id,name',
            'trainers:id,name',
            'learners:id,name',
        ]);

        $messages = GroupMessage::query()
            ->with('sender:id,name')
            ->where('group_id', $group->id)
            ->when($request->integer('after_id') > 0, fn ($query) => $query->where('id', '>', $request->integer('after_id')))
            ->latest('id')
            ->take(100)
            ->get()
            ->reverse()
            ->map(fn (GroupMessage $message) => $this->messagePayload($message))
            ->values();

        if ($request->expectsJson()) {
            return response()->json([
                'group' => [
                    'id' => $group->id,
                    'name' => $group->name,
                    'organization' => $group->organization?->name,
                ],
                'messages' => $messages,
                'latest_id' => data_get($messages->last(), 'id', 0),
            ]);
        }

        return view('chats.show', compact('group', 'messages'));
    }

    public function store(Request $request, Group $group, ChatContentScanService $scan): RedirectResponse|JsonResponse
    {
        $this->authorizeGroup($group);

        $data = $request->validate([
            'body' => ['nullable', 'string', 'max:4000'],
            'attachment' => ['nullable', 'file', 'mimetypes:application/pdf,image/jpeg,image/png,image/webp', 'max:10240'],
        ]);

        $body = trim((string) ($data['body'] ?? ''));
        $attachment = $request->file('attachment');

        if ($body === '' && ! $attachment) {
            return back()
                ->withErrors(['body' => 'Add a text message or attach a PDF/image.'])
                ->withInput();
        }

        $scanResult = $scan->scan($body !== '' ? $body : null, $attachment);

        if (! $scanResult['allowed']) {
            $errors = [];

            if (! empty($scanResult['text_issues'])) {
                $errors['body'] = implode(' ', $scanResult['text_issues']);
            }

            if (! empty($scanResult['attachment_issues'])) {
                $errors['attachment'] = implode(' ', $scanResult['attachment_issues']);
            }

            return back()
                ->withErrors($errors ?: ['body' => 'Unable to send this message.'])
                ->withInput();
        }

        DB::transaction(function () use ($group, $body, $attachment) {
            $message = GroupMessage::create([
                'group_id' => $group->id,
                'sender_id' => auth()->id(),
                'body' => $body !== '' ? $body : null,
                'scan_status' => 'clean',
            ]);

            if ($attachment) {
                $path = $attachment->store("group-chats/{$group->id}/messages/".auth()->id(), 'public');

                $message->update([
                    'attachment_path' => $path,
                    'attachment_original_name' => $attachment->getClientOriginalName(),
                    'attachment_mime_type' => $attachment->getClientMimeType(),
                    'attachment_size' => $attachment->getSize(),
                ]);
            }
        });

        $message = GroupMessage::query()
            ->with('sender:id,name')
            ->where('group_id', $group->id)
            ->latest('id')
            ->firstOrFail();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->messagePayload($message),
            ]);
        }

        return back()->with('success', 'Message sent successfully.');
    }

    private function authorizeGroup(Group $group): void
    {
        $user = auth()->user();
        $groupIds = app(GroupChatReadService::class)->accessibleGroups($user);

        abort_unless($groupIds->contains($group->id), 403);
    }

    private function messagePayload(GroupMessage $message): array
    {
        return [
            'id' => $message->id,
            'group_id' => $message->group_id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender?->name ?? 'System',
            'body' => $message->body,
            'rendered_body' => $message->body
                ? nl2br(e($message->body))
                : '',
            'created_at' => optional($message->created_at)->toIso8601String(),
            'created_label' => optional($message->created_at)->format('d M Y, h:i A'),
            'attachment_original_name' => $message->attachment_original_name,
            'attachment_mime_type' => $message->attachment_mime_type,
            'attachment_size' => $message->attachment_size,
            'attachment_url' => $message->attachment_path ? Storage::url($message->attachment_path) : null,
            'is_image' => str_starts_with($message->attachment_mime_type ?? '', 'image/'),
        ];
    }
}
