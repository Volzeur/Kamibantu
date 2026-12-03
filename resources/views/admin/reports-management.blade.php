<x-layouts.admin title="User Reports">
    <h1 class="text-2xl font-bold mb-6">User Reports</h1>

    <div class="rounded-xl border border-border bg-card p-5">
        <table id="reports-table" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reporter</th>
                    <th>Reported</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>{{ $report->reporter->name }}</td>
                        <td>{{ $report->reportedUser->name }}</td>
                        <td>{{ $report->reason_label }}</td>
                        <td>
                            @if($report->status === 'open')
                                <span class="badge-open">Open</span>
                            @elseif($report->status === 'investigating')
                                <span style="display:inline-flex;padding:0.2rem 0.6rem;border-radius:9999px;font-size:0.7rem;font-weight:500;background:rgba(245,158,11,0.1);color:#d97706;">Investigating</span>
                            @elseif($report->status === 'resolved')
                                <span class="badge-closed">Resolved</span>
                            @else
                                <span class="badge-closed">Dismissed</span>
                            @endif
                        </td>
                        <td>{{ $report->created_at->format('Y-m-d') }}</td>
                        <td><a href="{{ route('admin.reports-management.show', $report) }}" class="btn-action">Review</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            $('#reports-table').DataTable({
                autoWidth: false, order: [[0, 'desc']], pageLength: 25,
                layout: { topStart: { pageLength: { menu: [10, 25, 50] } }, topEnd: { search: { placeholder: 'Search...' } }, bottomStart: 'info', bottomEnd: { paging: { numbers: 3 } } },
                columnDefs: [{ orderable: false, targets: -1 }],
                initComplete: function() { $(this).css('width', '100%'); }
            });
        });
    </script>
    @endpush
</x-layouts.admin>