<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanPost;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        $pending = LoanPost::pendingApproval()->with('user')->latest()->get();
        $reviewed = LoanPost::whereIn('approval_status', ['approved', 'rejected'])
            ->with(['user', 'reviewer'])
            ->latest('reviewed_at')
            ->limit(50)
            ->get();

        return view('admin.approvals', compact('pending', 'reviewed'));
    }

    public function approve(LoanPost $post)
    {
        $post->update([
            'approval_status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', "Post \"{$post->title}\" approved and visible on feed.");
    }

    public function reject(Request $request, LoanPost $post)
    {
        $request->validate(['rejection_reason' => 'required|string|max:500']);

        $post->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', "Post \"{$post->title}\" rejected.");
    }
}