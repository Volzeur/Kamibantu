<x-layouts.app title="Report User">
    <div class="mb-6">
        <a href="{{ route('chat.show', $conversation) }}" class="inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to chat
        </a>
    </div>

    <div class="rounded-xl border border-destructive/20 bg-card p-6">
        <h1 class="text-xl font-semibold text-destructive mb-1">Report {{ $otherUser->name }}</h1>
        <p class="text-sm text-muted-foreground mb-6">Help us keep the platform safe. Our team will review your report.</p>

        <form method="POST" action="{{ route('report.store', $conversation) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="reason" class="block text-sm font-medium mb-1.5">Reason</label>
                <select name="reason" id="reason" required
                        class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2">
                    <option value="">Select a reason...</option>
                    <option value="scam">Scam / Fraud</option>
                    <option value="harassment">Harassment</option>
                    <option value="fake_identity">Fake Identity</option>
                    <option value="non_payment">Non-Payment</option>
                    <option value="other">Other</option>
                </select>
                @error('reason') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium mb-1.5">Description</label>
                <textarea name="description" id="description" rows="4" required
                          placeholder="Describe what happened..."
                          class="w-full rounded-lg border border-input bg-background px-3 py-2 text-sm placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 resize-y">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="evidence" class="block text-sm font-medium mb-1.5">Evidence (optional)</label>
                <input type="file" name="evidence" id="evidence" accept="image/*"
                       class="block w-full text-sm text-muted-foreground file:mr-4 file:rounded-lg file:border-0 file:bg-muted file:px-4 file:py-2 file:text-sm file:font-medium file:text-foreground hover:file:bg-muted/80">
                <p class="mt-1 text-xs text-muted-foreground">Screenshot or photo evidence. Max 4MB.</p>
            </div>

            <button type="submit"
                    class="rounded-lg bg-destructive px-6 py-2.5 text-sm font-medium text-destructive-foreground hover:bg-destructive/90 transition-colors">
                Submit Report
            </button>
        </form>
    </div>
</x-layouts.app>