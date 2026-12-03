<x-layouts.app title="My Transactions">
    <h1 class="text-xl font-bold mb-6">Transaction History</h1>

    {{-- As Borrower --}}
    <div class="mb-8">
        <h2 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-3">Loans Received</h2>
        @forelse($asBorrower as $tx)
            <div class="rounded-xl border border-border bg-card p-4 mb-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold">{{ $tx->loanPost->title }}</p>
                        <p class="text-xs text-muted-foreground">From: {{ $tx->lender->name }} · {{ $tx->created_at->format('M j, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">{{ $tx->formatted_amount }}</p>
                        <span class="badge-{{ $tx->status === 'completed' ? 'closed' : 'open' }}">{{ $tx->status_label }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-muted-foreground">No loans received yet.</p>
        @endforelse
    </div>

    {{-- As Lender --}}
    <div>
        <h2 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-3">Loans Given</h2>
        @forelse($asLender as $tx)
            <div class="rounded-xl border border-border bg-card p-4 mb-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold">{{ $tx->loanPost->title }}</p>
                        <p class="text-xs text-muted-foreground">To: {{ $tx->borrower->name }} · {{ $tx->created_at->format('M j, Y') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">{{ $tx->formatted_amount }}</p>
                        <span class="badge-{{ $tx->status === 'completed' ? 'closed' : 'open' }}">{{ $tx->status_label }}</span>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-muted-foreground">No loans given yet.</p>
        @endforelse
    </div>
</x-layouts.app>