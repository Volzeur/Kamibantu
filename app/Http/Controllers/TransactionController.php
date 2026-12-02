<?php

namespace App\Http\Controllers;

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
}