<x-layouts.app :title="$post->title">
    <div class="mb-6">
        <a href="{{ route('feed') }}" class="inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to feed
        </a>
    </div>

    <article class="rounded-xl border border-border bg-card overflow-hidden">
        {{-- Header --}}
        <div class="p-6 pb-0">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <img src="{{ $post->user->avatar_url }}" alt="" class="h-12 w-12 rounded-full object-cover ring-1 ring-border">
                    <div>
                        <p class="font-semibold">{{ $post->user->name }}</p>
                        <p class="text-xs text-muted-foreground">
                            @if($post->updated_at->gt($post->created_at->addSecond()))
                                edited {{ $post->updated_at->diffForHumans() }}
                            @else
                                {{ $post->created_at->diffForHumans() }}
                            @endif
                        </p>
                    </div>
                </div>
                @if($post->status === 'closed')
                    <span class="inline-flex items-center rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground">Closed</span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-3 py-1 text-xs font-medium text-success">Open</span>
                @endif
            </div>

            @if($post->approval_status === 'pending')
                <div class="mt-4 rounded-lg border border-warning/20 bg-warning/5 px-4 py-3 text-sm text-warning">
                    This post is pending admin approval. It won't appear on the public feed until verified.
                </div>
            @elseif($post->approval_status === 'rejected')
                <div class="mt-4 rounded-lg border border-destructive/20 bg-destructive/5 px-4 py-3 text-sm text-destructive">
                    This post was rejected. Reason: {{ $post->rejection_reason }}
                </div>
            @endif

            <h1 class="mt-4 text-2xl font-bold leading-tight">{{ $post->title }}</h1>
        </div>

        {{-- Loan details card --}}
        <div class="mx-6 mt-4 rounded-lg border border-border bg-muted/30 p-4">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div>
                    <p class="text-xs text-muted-foreground uppercase tracking-wider">Amount</p>
                    <p class="mt-1 text-lg font-bold">{{ $post->formatted_amount }}</p>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground uppercase tracking-wider">Interest</p>
                    <p class="mt-1 text-lg font-bold">{{ $post->interest_rate }}%</p>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground uppercase tracking-wider">Repay In</p>
                    <p class="mt-1 text-lg font-bold">{{ $post->formatted_repayment }}</p>
                </div>
                <div>
                    <p class="text-xs text-muted-foreground uppercase tracking-wider">Collateral</p>
                    <p class="mt-1 text-sm font-medium">{{ $post->collateral_description }}</p>
                </div>
            </div>
        </div>

        {{-- Description --}}
        <div class="p-6 prose prose-sm prose-zinc max-w-none">
            {!! $post->description !!}
        </div>

        {{-- Actions --}}
        <div class="border-t border-border px-6 py-4 flex flex-wrap items-center gap-3">
            @auth
                @if(auth()->id() !== $post->user_id && $post->isOpen() && $post->approval_status === 'approved')
                    @php
                        $pendingTx = \App\Models\Transaction::where('loan_post_id', $post->id)->where('status', 'pending')->first();
                    @endphp

                    @if($pendingTx)
                        <div class="inline-flex items-center gap-2 rounded-lg border border-warning/30 bg-warning/5 px-5 py-2.5 text-sm font-medium text-warning">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Funding pending approval from borrower
                        </div>
                    @else
                        <form method="POST" action="{{ route('transactions.fund', $post) }}"
                              onsubmit="return confirm('Send a funding request to {{ $post->user->name }} for {{ $post->formatted_amount }}?')">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-lg bg-success px-5 py-2.5 text-sm font-medium text-white hover:bg-success/90 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Fund This Loan — {{ $post->formatted_amount }}
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('chat.start', $post) }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                            Chat with Borrower
                        </button>
                    </form>
                @elseif(auth()->id() !== $post->user_id && !$post->isOpen())
                    <p class="text-sm text-muted-foreground">This loan has been funded and closed.</p>
                @endif

                @if(auth()->id() === $post->user_id)
                    @if($post->isOpen())
                        <form method="POST" action="{{ route('posts.close', $post) }}"
                              onsubmit="return confirm('Close offers? Your post will be hidden from the feed.')">
                            @csrf @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg border border-destructive/30 text-destructive px-4 py-2.5 text-sm font-medium hover:bg-destructive/5 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                Close Offers
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('posts.edit', $post) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-border px-4 py-2.5 text-sm font-medium hover:bg-muted transition-colors">Edit</a>
                    <a href="{{ route('posts.pdf', $post) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-border px-4 py-2.5 text-sm font-medium hover:bg-muted transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        Download PDF
                    </a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}"
                          onsubmit="return confirm('Delete this post permanently?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg px-4 py-2.5 text-sm font-medium text-destructive hover:bg-destructive/5 transition-colors">Delete</button>
                    </form>
                @endif
            @endauth
        </div>
    </article>
</x-layouts.app>