<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\LoanPost;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $conversations = Conversation::where('borrower_id', $userId)
            ->orWhere('lender_id', $userId)
            ->with(['loanPost', 'borrower', 'lender', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        if ($conversation->borrower_id !== $userId && $conversation->lender_id !== $userId && !$request->user()->isAdmin()) {
            abort(403);
        }

        // Mark messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load(['loanPost.user', 'borrower', 'lender', 'messages.sender']);
        $otherUser = $conversation->otherParticipant($userId);

        return view('chat.show', compact('conversation', 'otherUser'));
    }

    public function start(Request $request, LoanPost $post)
    {
        $userId = $request->user()->id;

        if ($post->user_id === $userId) {
            return back()->with('error', 'You cannot chat with yourself.');
        }

        $conversation = Conversation::firstOrCreate([
            'loan_post_id' => $post->id,
            'borrower_id' => $post->user_id,
            'lender_id' => $userId,
        ]);

        return redirect()->route('chat.show', $conversation);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        if ($conversation->borrower_id !== $userId && $conversation->lender_id !== $userId) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'conversation_id' => $conversation->id,
            'sender_id' => $userId,
            'body' => $validated['body'],
        ];

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('chat-attachments', 'public');
        }

        Message::create($data);
        $conversation->update(['last_message_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function poll(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        if ($conversation->borrower_id !== $userId && $conversation->lender_id !== $userId && !$request->user()->isAdmin()) {
            abort(403);
        }

        $after = $request->get('after', 0);

        $messages = $conversation->messages()
            ->where('id', '>', $after)
            ->with('sender')
            ->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'body' => $m->body,
                'attachment_url' => $m->attachment ? asset('storage/' . $m->attachment) : null,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->name,
                'is_mine' => $m->sender_id === $userId,
                'time' => $m->created_at->format('H:i'),
                'read' => $m->isRead(),
            ]);

        // Mark new messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['messages' => $messages]);
    }
}