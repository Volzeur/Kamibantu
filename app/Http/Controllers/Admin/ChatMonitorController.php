<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;

class ChatMonitorController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['loanPost', 'borrower', 'lender'])
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->get();

        return view('admin.chat-monitor', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $conversation->load(['loanPost', 'borrower', 'lender', 'messages.sender']);

        return view('admin.chat-detail', compact('conversation'));
    }
}