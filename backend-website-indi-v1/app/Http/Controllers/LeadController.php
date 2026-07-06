<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function __construct(
        protected LeadService $leadService
    ) {}

    /**
     * Display a listing of leads with filters.
     */
    public function index(Request $request): View
    {
        $query = Lead::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->status($request->status);
        }

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Date range filter
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        $leads = $query->orderBy('created_at', 'desc')->paginate(25);

        return view('admin.leads.index', compact('leads'));
    }

    /**
     * Display the specified lead.
     */
    public function show(Lead $lead): View
    {
        $lead->load('statusHistory');
        return view('admin.leads.show', compact('lead'));
    }

    /**
     * Update the lead status.
     */
    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $this->leadService->updateStatus($lead, $request->status);

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead status updated successfully');
    }

    /**
     * Remove the specified lead.
     */
    public function destroy(Lead $lead): RedirectResponse
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead deleted successfully');
    }

    /**
     * Bulk update lead status.
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'lead_ids' => 'required|array',
            'lead_ids.*' => 'exists:leads,id',
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $count = $this->leadService->bulkUpdateStatus($request->lead_ids, $request->status);

        return redirect()->route('admin.leads.index')
            ->with('success', "{$count} leads updated successfully");
    }

    /**
     * Revert lead status to previous value.
     */
    public function revert(Lead $lead): RedirectResponse
    {
        $result = $this->leadService->revertStatus($lead);

        if (!$result) {
            return redirect()->route('admin.leads.index')
                ->with('error', 'No previous status found to revert');
        }

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead status reverted successfully');
    }
}
