<x-layouts.app title="Messages">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold">Messages</h1>
    </div>

    @forelse($conversations as $conv)
        @php $other = $conv->otherParticipant(auth()->id()); $unread = $conv->unreadCountFor(auth()->id()); @endphp
        <a href="{{ route('chat.show', $conv) }}" class="block -mx-4 px-4 py-4 border-b border-border hover:bg-muted/30 transition-colors">
            <div class="flex gap-3">
                <img src="{{ $other->avatar_url }}" alt="" class="h-10 w-10 rounded-full object-fit-cover ring-1 ring-border shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold">{{ $other->name }}</span>
                        <span class="text-xs text-muted-foreground">{{ $conv->last_message_at?->diffForHumans() ?? 'New' }}</span>
                    </div>
                    <p class="text-xs text-muted-foreground mt-0.5 truncate">Re: {{ $conv->loanPost->title }}</p>
                    @if($conv->messages->first())
                        <p class="text-sm text-muted-foreground mt-1 truncate">{{ $conv->messages->first()->body }}</p>
                    @endif
                </div>
                @if($unread > 0)
                    <span class="shrink-0 self-center flex h-5 w-5 items-center justify-center rounded-full bg-primary text-[10px] font-bold text-primary-foreground">{{ $unread }}</span>
                @endif
            </div>
        </a>
    @empty
        <div class="py-16 text-center">
            <p class="text-muted-foreground">No conversations yet.</p>
            <p class="text-sm text-muted-foreground mt-1">Start a chat from any loan post.</p>
        </div>
    @endforelse
</x-layouts.app>