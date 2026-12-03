<x-layouts.admin title="Conversation #{{ $conversation->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.chats') }}" class="text-sm text-muted-foreground hover:text-foreground">← Back to chats</a>
    </div>

    <div class="rounded-xl border border-border bg-card p-5 mb-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-lg font-semibold">{{ $conversation->borrower->name }} ↔ {{ $conversation->lender->name }}</h1>
                <p class="text-sm text-muted-foreground">Re: {{ $conversation->loanPost->title }}</p>
            </div>
            <span class="text-xs text-muted-foreground">{{ $conversation->messages->count() }} messages</span>
        </div>
    </div>

    <div class="rounded-xl border border-border bg-card p-5 space-y-3 max-h-[600px] overflow-y-auto">
        @foreach($conversation->messages as $msg)
            <div class="flex {{ $msg->sender_id === $conversation->borrower_id ? 'justify-start' : 'justify-end' }}">
                <div class="max-w-[70%]">
                    <p class="text-[10px] text-muted-foreground mb-0.5 {{ $msg->sender_id === $conversation->borrower_id ? '' : 'text-right' }}">{{ $msg->sender->name }} · {{ $msg->created_at->format('M j, H:i') }}</p>
                    <div class="{{ $msg->sender_id === $conversation->borrower_id ? 'bg-muted' : 'bg-primary text-primary-foreground' }} rounded-2xl px-4 py-2.5">
                        @if($msg->attachment)
                            <img src="{{ asset('storage/' . $msg->attachment) }}" class="rounded-lg mb-2 max-w-full">
                        @endif
                        <p class="text-sm whitespace-pre-wrap">{{ $msg->body }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.admin>