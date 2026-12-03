<x-layouts.admin title="Report #{{ $report->id }}">
    <div class="mb-6">
        <a href="{{ route('admin.reports-management') }}" class="text-sm text-muted-foreground hover:text-foreground">← Back to reports</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Report Info --}}
        <div class="rounded-xl border border-border bg-card p-5">
            <h2 class="text-lg font-semibold mb-4">Report Details</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between"><dt class="text-muted-foreground">Reporter</dt><dd class="font-medium">{{ $report->reporter->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted-foreground">Reported User</dt><dd class="font-medium">{{ $report->reportedUser->name }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted-foreground">Reason</dt><dd class="font-medium">{{ $report->reason_label }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted-foreground">Date</dt><dd>{{ $report->created_at->format('M j, Y H:i') }}</dd></div>
                <div class="flex justify-between"><dt class="text-muted-foreground">Status</dt><dd class="font-medium">{{ ucfirst($report->status) }}</dd></div>
            </dl>
            <div class="mt-4 pt-4 border-t border-border">
                <p class="text-xs text-muted-foreground uppercase tracking-wider mb-1">Description</p>
                <p class="text-sm">{{ $report->description }}</p>
            </div>
            @if($report->evidence)
                <div class="mt-4">
                    <p class="text-xs text-muted-foreground uppercase tracking-wider mb-2">Evidence</p>
                    <img src="{{ asset('storage/' . $report->evidence) }}" class="rounded-lg max-w-full border border-border">
                </div>
            @endif
            @if($report->conversation)
                <a href="{{ route('admin.chats.show', $report->conversation) }}" class="inline-flex items-center gap-1 mt-4 text-sm text-primary hover:underline">View full conversation →</a>
            @endif
        </div>

        {{-- Admin Action --}}
        <div class="rounded-xl border border-border bg-card p-5">
            <h2 class="text-lg font-semibold mb-4">Take Action</h2>
            <form method="POST" action="{{ route('admin.reports-management.update', $report) }}" class="space-y-4">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-sm font-medium mb-1.5">Status</label>
                    <select name="status" class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm">
                        <option value="open" {{ $report->status === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="investigating" {{ $report->status === 'investigating' ? 'selected' : '' }}>Investigating</option>
                        <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Admin Notes</label>
                    <textarea name="admin_notes" rows="4" class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm resize-y">{{ $report->admin_notes }}</textarea>
                </div>
                <button type="submit" class="rounded-lg bg-primary px-5 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 transition-colors">Update Report</button>
            </form>
        </div>
    </div>
</x-layouts.admin>