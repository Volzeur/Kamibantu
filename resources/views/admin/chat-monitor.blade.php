<x-layouts.admin title="Chat Monitor">
    <h1 class="text-2xl font-bold mb-6">Chat Monitor</h1>
    <p class="text-sm text-muted-foreground mb-4">View all user conversations for safety monitoring.</p>

    <div class="rounded-xl border border-border bg-card p-5">
        <table id="chats-table" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Borrower</th>
                    <th>Lender</th>
                    <th>Post</th>
                    <th>Messages</th>
                    <th>Last Active</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($conversations as $conv)
                    <tr>
                        <td>{{ $conv->id }}</td>
                        <td>{{ $conv->borrower->name }}</td>
                        <td>{{ $conv->lender->name }}</td>
                        <td>{{ Str::limit($conv->loanPost->title, 25) }}</td>
                        <td>{{ $conv->messages_count }}</td>
                        <td>{{ $conv->last_message_at?->diffForHumans() ?? 'Never' }}</td>
                        <td><a href="{{ route('admin.chats.show', $conv) }}" class="btn-action">View</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            $('#chats-table').DataTable({
                autoWidth: false, order: [[5, 'desc']], pageLength: 25,
                layout: { topStart: { pageLength: { menu: [10, 25, 50] } }, topEnd: { search: { placeholder: 'Search...' } }, bottomStart: 'info', bottomEnd: { paging: { numbers: 3 } } },
                columnDefs: [{ orderable: false, targets: -1 }],
                initComplete: function() { $(this).css('width', '100%'); }
            });
        });
    </script>
    @endpush
</x-layouts.admin>