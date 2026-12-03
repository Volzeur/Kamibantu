<x-layouts.admin title="Post Approvals">
    <h1 class="text-2xl font-bold mb-6">Post Approvals</h1>

    {{-- Pending --}}
    <div class="rounded-xl border border-border bg-card p-5 mb-6">
        <h2 class="text-sm font-semibold mb-4">Pending Review ({{ $pending->count() }})</h2>

        @forelse($pending as $post)
            <div class="border-b border-border last:border-0 py-4 first:pt-0 last:pb-0">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="{{ $post->user->avatar_url }}" class="h-6 w-6 rounded-full">
                            <span class="text-sm font-medium">{{ $post->user->name }}</span>
                            <span class="text-xs text-muted-foreground">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 class="font-semibold">{{ $post->title }}</h3>
                        <p class="text-sm text-muted-foreground mt-1">{{ Str::limit(strip_tags(html_entity_decode($post->description)), 100) }}</p>
                        <div class="flex gap-3 mt-2 text-xs text-muted-foreground">
                            <span>Rp {{ number_format($post->amount_needed, 0, ',', '.') }}</span>
                            <span>{{ $post->interest_rate }}%</span>
                            <span>{{ $post->formatted_repayment }}</span>
                        </div>
                        @if($post->ktp_photo)
                            <a href="{{ $post->ktp_photo_url }}" target="_blank" ...>View KTP</a>
                        @endif
                    </div>
                    <div class="flex flex-col gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.approvals.approve', $post) }}">
                            @csrf @method('PATCH')
                            <button class="btn-action w-full justify-center" style="color:#0f766e; border-color:rgba(15,118,110,0.3)">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.approvals.reject', $post) }}"
                              onsubmit="this.querySelector('[name=rejection_reason]').value = prompt('Rejection reason:'); return this.querySelector('[name=rejection_reason]').value !== '';">
                            @csrf @method('PATCH')
                            <input type="hidden" name="rejection_reason" value="">
                            <button class="btn-action btn-danger w-full justify-center">Reject</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-muted-foreground py-4 text-center">No posts pending approval.</p>
        @endforelse
    </div>

    {{-- Recently Reviewed --}}
    <div class="rounded-xl border border-border bg-card p-5">
        <h2 class="text-sm font-semibold mb-4">Recently Reviewed</h2>
        <table id="reviewed-table" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Reviewed By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reviewed as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->user->name }}</td>
                        <td>{{ Str::limit($post->title, 30) }}</td>
                        <td>
                            @if($post->approval_status === 'approved')
                                <span class="badge-open">Approved</span>
                            @else
                                <span class="badge-closed">Rejected</span>
                            @endif
                        </td>
                        <td>{{ $post->reviewer?->name ?? '-' }}</td>
                        <td>{{ $post->reviewed_at?->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            $('#reviewed-table').DataTable({
                autoWidth: false, order: [[5, 'desc']], pageLength: 10,
                layout: { topStart: null, topEnd: { search: { placeholder: 'Search...' } }, bottomStart: 'info', bottomEnd: { paging: { numbers: 3 } } },
                initComplete: function() { $(this).css('width', '100%'); }
            });
        });
    </script>
    @endpush
</x-layouts.admin>