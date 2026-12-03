<?php

namespace App\Http\Controllers;

use App\Models\LoanPost;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $asBorrower = Transaction::where('borrower_id', $userId)
            ->with(['loanPost', 'lender'])
            ->latest()
            ->get();

        $asLender = Transaction::where('lender_id', $userId)
            ->with(['loanPost', 'borrower'])
            ->latest()
            ->get();

        return view('transactions.index', compact('asBorrower', 'asLender'));
    }

    public function show(Transaction $transaction)
    {
        $this->authorize('view', $transaction);
        $transaction->load(['loanPost', 'borrower', 'lender']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Step 1: Lender clicks "Fund This Loan"
     * Creates a pending transaction. Post stays open until borrower accepts.
     */
    public function fund(Request $request, LoanPost $post)
    {
        $userId = $request->user()->id;

        if ($post->user_id === $userId) {
            return back()->with('error', 'You cannot fund your own loan.');
        }

        if (!$post->isOpen()) {
            return back()->with('error', 'This loan is no longer available.');
        }

        // Prevent duplicate pending/funded transactions
        $exists = Transaction::where('loan_post_id', $post->id)
            ->whereIn('status', ['pending', 'funded'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'This loan already has a pending or completed funding request.');
        }

        // Calculate due date based on repayment period
        $dueDays = match ($post->repayment_unit) {
            'days' => $post->repayment_period,
            'weeks' => $post->repayment_period * 7,
            'months' => $post->repayment_period * 30,
            'years' => $post->repayment_period * 365,
            default => $post->repayment_period * 30,
        };

        Transaction::create([
            'loan_post_id' => $post->id,
            'borrower_id' => $post->user_id,
            'lender_id' => $userId,
            'amount' => $post->amount_needed,
            'interest_rate' => $post->interest_rate,
            'total_repayable' => $post->total_with_interest,
            'status' => 'pending',
            'due_at' => now()->addDays($dueDays),
        ]);

        return redirect()->route('transactions.index')
            ->with('success', "Funding request sent to {$post->user->name}. Waiting for their approval.");
    }

    /**
     * Step 2: Borrower clicks "Accept Funding"
     * Transaction becomes funded, post closes immediately.
     */
    public function accept(Request $request, Transaction $transaction)
    {
        $userId = $request->user()->id;

        if ($transaction->borrower_id !== $userId) {
            abort(403);
        }

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'This transaction is no longer pending.');
        }

        $transaction->update([
            'status' => 'funded',
            'funded_at' => now(),
        ]);

        // Close the post immediately
        $transaction->loanPost->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return back()->with('success', "Funding accepted! The loan post has been closed. Coordinate payment with {$transaction->lender->name} via chat.");
    }

    /**
     * Borrower rejects the funding request. Post stays open.
     */
    public function reject(Request $request, Transaction $transaction)
    {
        $userId = $request->user()->id;

        if ($transaction->borrower_id !== $userId) {
            abort(403);
        }

        if ($transaction->status !== 'pending') {
            return back()->with('error', 'This transaction is no longer pending.');
        }

        $transaction->update(['status' => 'cancelled']);

        return back()->with('success', 'Funding request rejected. Your post remains open for other lenders.');
    }
}