<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportManagementController extends Controller
{
    public function index()
    {
        $reports = Report::with(['reporter', 'reportedUser', 'conversation', 'loanPost', 'handler'])
            ->latest()
            ->get();

        return view('admin.reports-management', compact('reports'));
    }

    public function show(Report $report)
    {
        $report->load(['reporter', 'reportedUser', 'conversation.messages.sender', 'loanPost', 'handler']);

        return view('admin.report-detail', compact('report'));
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,investigating,resolved,dismissed'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'handled_by' => auth()->id(),
            'resolved_at' => in_array($validated['status'], ['resolved', 'dismissed']) ? now() : null,
        ]);

        return back()->with('success', 'Report updated.');
    }
}