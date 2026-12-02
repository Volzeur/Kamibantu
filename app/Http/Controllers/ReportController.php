<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        if ($conversation->borrower_id !== $userId && $conversation->lender_id !== $userId) {
            abort(403);
        }

        $otherUser = $conversation->otherParticipant($userId);

        return view('chat.report', compact('conversation', 'otherUser'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        $validated = $request->validate([
            'reason' => ['required', 'in:scam,harassment,fake_identity,non_payment,other'],
            'description' => ['required', 'string', 'max:2000'],
            'evidence' => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'reporter_id' => $userId,
            'reported_user_id' => $conversation->otherParticipant($userId)->id,
            'conversation_id' => $conversation->id,
            'loan_post_id' => $conversation->loan_post_id,
            'reason' => $validated['reason'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('evidence')) {
            $data['evidence'] = $request->file('evidence')->store('report-evidence', 'public');
        }

        Report::create($data);

        return redirect()->route('chat.show', $conversation)
            ->with('success', 'Report submitted. Our team will review it shortly.');
    }
}