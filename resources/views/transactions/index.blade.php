<x-layouts.app title="My Transactions">
    <h1 class="text-xl font-bold mb-6">Transaction History</h1>

    @if(session('success'))
        <div class="mb-4 rounded-lg border border-success/20 bg-success/5 px-4 py-3 text-sm text-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-lg border border-destructive/20 bg-destructive/5 px-4 py-3 text-sm text-destructive">
            {{ session('error') }}
        </div>
    @endif

    {{-- As Borrower --}}
    <div class="mb-8">
        <h2 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-3">Loans I Received</h2>
        @forelse($asBorrower as $tx)
            <div class="rounded-xl border {{ $tx->status === 'pending' ? 'border-warning/30' : 'border-border' }} bg-card p-4 mb-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold">{{ $tx->loanPost->title }}</p>
                        <p class="text-xs text-muted-foreground">From: {{ $tx->lender->name }} · {{ $tx->created_at->format('M j, Y') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">Due: {{ $tx->due_at?->format('M j, Y') }} · Repay: Rp {{ number_format($tx->total_repayable, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">{{ $tx->formatted_amount }}</p>
                        @if($tx->status === 'pending')
                            <span style="display:inline-flex;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:500;background:rgba(245,158,11,0.1);color:#d97706;">Awaiting Your Approval</span>
                        @elseif($tx->status === 'funded')
                            <span class="badge-open">Funded</span>
                        @elseif($tx->status === 'cancelled')
                            <span class="badge-closed">Rejected</span>
                        @else
                            <span class="badge-open">{{ $tx->status_label }}</span>
                        @endif
                    </div>
                </div>

                @if($tx->status === 'pending')
                    <div class="mt-3 pt-3 border-t border-border flex items-center justify-between flex-wrap gap-2">
                        <p class="text-xs text-muted-foreground">{{ $tx->lender->name }} wants to fund this loan. Accept to close your post and proceed.</p>
                        <div class="flex gap-2 shrink-0">
                            <form method="POST" action="{{ route('transactions.reject', $tx) }}"
                                  onsubmit="return confirm('Reject this funding request?')">
                                @csrf
                                <button class="rounded-lg border border-border px-3 py-1.5 text-xs font-medium text-muted-foreground hover:text-foreground hover:bg-muted transition-colors">Reject</button>
                            </form>
                            <form method="POST" action="{{ route('transactions.accept', $tx) }}"
                                  onsubmit="return confirm('Accept funding from {{ $tx->lender->name }}? This will close your post immediately.')">
                                @csrf
                                <button class="rounded-lg bg-success px-3 py-1.5 text-xs font-medium text-white hover:bg-success/90 transition-colors">Accept Funding</button>
                            </form>
                        </div>
                    </div>
                @elseif($tx->status === 'funded')
                    <div class="mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-muted-foreground">Funding accepted on {{ $tx->funded_at?->format('M j, Y') }}. Coordinate bank transfer with {{ $tx->lender->name }} via chat.</p>
                        <form method="POST" action="{{ route('chat.start', $tx->loanPost) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-primary hover:underline mt-1">Open chat →</button>
                        </form>
                    </div>
                @elseif($tx->status === 'cancelled')
                    <div class="mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-muted-foreground">You rejected this funding request. Your post remained open.</p>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-muted-foreground">No loans received yet.</p>
        @endforelse
    </div>

    {{-- As Lender --}}
    <div>
        <h2 class="text-sm font-semibold text-muted-foreground uppercase tracking-wider mb-3">Loans I Funded</h2>
        @forelse($asLender as $tx)
            <div class="rounded-xl border {{ $tx->status === 'pending' ? 'border-warning/30' : 'border-border' }} bg-card p-4 mb-3">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold">{{ $tx->loanPost->title }}</p>
                        <p class="text-xs text-muted-foreground">To: {{ $tx->borrower->name }} · {{ $tx->created_at->format('M j, Y') }}</p>
                        <p class="text-xs text-muted-foreground mt-1">Due: {{ $tx->due_at?->format('M j, Y') }} · Repay: Rp {{ number_format($tx->total_repayable, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">{{ $tx->formatted_amount }}</p>
                        @if($tx->status === 'pending')
                            <span style="display:inline-flex;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:500;background:rgba(245,158,11,0.1);color:#d97706;">Waiting for Borrower</span>
                        @elseif($tx->status === 'funded')
                            <span class="badge-open">Funded</span>
                        @elseif($tx->status === 'cancelled')
                            <span class="badge-closed">Rejected by Borrower</span>
                        @else
                            <span class="badge-open">{{ $tx->status_label }}</span>
                        @endif
                    </div>
                </div>

                @if($tx->status === 'pending')
                    <div class="mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-muted-foreground">⏳ Waiting for {{ $tx->borrower->name }} to approve your funding request.</p>
                    </div>
                @elseif($tx->status === 'funded')
                    <div class="mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-muted-foreground">Borrower accepted on {{ $tx->funded_at?->format('M j, Y') }}. Transfer Rp {{ number_format($tx->amount, 0, ',', '.') }} to {{ $tx->borrower->name }}'s bank account.</p>
                        <form method="POST" action="{{ route('chat.start', $tx->loanPost) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-xs text-primary hover:underline mt-1">Open chat →</button>
                        </form>
                    </div>
                @elseif($tx->status === 'cancelled')
                    <div class="mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-muted-foreground">{{ $tx->borrower->name }} rejected your funding request.</p>
                    </div>
                @endif
            </div>
        @empty
            <p class="text-sm text-muted-foreground">You haven't funded any loans yet.</p>
        @endforelse
    </div>
</x-layouts.app>