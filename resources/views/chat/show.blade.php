<x-layouts.app title="Chat with {{ $otherUser->name }}">
    <div class="flex flex-col h-[calc(100vh-8rem)]">
        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b border-border">
            <div class="flex items-center gap-3">
                <a href="{{ route('chat.index') }}" class="text-muted-foreground hover:text-foreground">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                </a>
                <img src="{{ $otherUser->avatar_url }}" alt="" class="h-9 w-9 rounded-full object-cover ring-1 ring-border">
                <div>
                    <p class="text-sm font-semibold">{{ $otherUser->name }}</p>
                    <p class="text-xs text-muted-foreground">Re: {{ Str::limit($conversation->loanPost->title, 30) }}</p>
                </div>
            </div>
            @if(!auth()->user()->isAdmin())
                <a href="{{ route('report.create', $conversation) }}"
                   class="rounded-lg border border-destructive/20 px-3 py-1.5 text-xs font-medium text-destructive hover:bg-destructive/5 transition-colors">
                    Report
                </a>
            @endif
        </div>

        {{-- Messages --}}
        <div id="messages-container" class="flex-1 overflow-y-auto py-4 space-y-3">
            @foreach($conversation->messages as $message)
                <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] {{ $message->sender_id === auth()->id() ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground' }} rounded-2xl px-4 py-2.5">
                        @if($message->attachment)
                            <img src="{{ asset('storage/' . $message->attachment) }}" alt="" class="rounded-lg mb-2 max-w-full">
                        @endif
                        <p class="text-sm whitespace-pre-wrap">{{ $message->body }}</p>
                        <p class="text-[10px] mt-1 {{ $message->sender_id === auth()->id() ? 'text-primary-foreground/60' : 'text-muted-foreground' }}">{{ $message->created_at->format('H:i') }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Input --}}
        @if(!auth()->user()->isAdmin())
            <form method="POST" action="{{ route('chat.send', $conversation) }}" enctype="multipart/form-data" class="pt-3 border-t border-border">
                @csrf
                <div class="flex items-end gap-2">
                    <label class="cursor-pointer rounded-lg p-2 text-muted-foreground hover:bg-muted transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
                        <input type="file" name="attachment" accept="image/*" class="hidden">
                    </label>
                    <textarea name="body" rows="1" required placeholder="Type a message..."
                              class="flex-1 resize-none rounded-lg border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"></textarea>
                    <button type="submit" class="rounded-lg bg-primary p-2.5 text-primary-foreground hover:bg-primary/90 transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                    </button>
                </div>
            </form>
        @else
            <p class="pt-3 border-t border-border text-xs text-muted-foreground text-center py-3">Admin view — read only</p>
        @endif
    </div>

    @push('scripts')
    <script>
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;

        let lastId = {{ $conversation->messages->last()?->id ?? 0 }};
        const pollUrl = '{{ route("chat.poll", $conversation) }}';
        const myId = {{ auth()->id() }};

        setInterval(function() {
            fetch(pollUrl + '?after=' + lastId)
                .then(r => r.json())
                .then(data => {
                    data.messages.forEach(msg => {
                        if (msg.id <= lastId) return;
                        lastId = msg.id;
                        const div = document.createElement('div');
                        div.className = 'flex ' + (msg.is_mine ? 'justify-end' : 'justify-start');
                        let imgHtml = msg.attachment_url ? '<img src="' + msg.attachment_url + '" class="rounded-lg mb-2 max-w-full">' : '';
                        div.innerHTML = '<div class="max-w-[75%] ' + (msg.is_mine ? 'bg-primary text-primary-foreground' : 'bg-muted text-foreground') + ' rounded-2xl px-4 py-2.5">' + imgHtml + '<p class="text-sm whitespace-pre-wrap">' + escapeHtml(msg.body) + '</p><p class="text-[10px] mt-1 ' + (msg.is_mine ? 'text-primary-foreground/60' : 'text-muted-foreground') + '">' + msg.time + '</p></div>';
                        container.appendChild(div);
                        container.scrollTop = container.scrollHeight;
                    });
                });
        }, 3000);

        function escapeHtml(text) {
            const d = document.createElement('div');
            d.textContent = text;
            return d.innerHTML;
        }
    </script>
    @endpush
</x-layouts.app>