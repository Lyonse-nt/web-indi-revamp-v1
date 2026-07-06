<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Services\LeadService;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    protected $leadService;

    public function __construct(LeadService $leadService)
    {
        $this->leadService = $leadService;
    }

    public function index(Request $request)
    {
        $query = Lead::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->search($request->search);
        }

        $leads = $query->latest()->paginate(25);

        return view('admin.leads.index', compact('leads'));
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $this->leadService->updateStatus($lead, $request->status);

        return back()->with('success', 'Status lead berhasil diupdate');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')
            ->with('success', 'Lead berhasil dihapus');
    }

    public function revert(Lead $lead)
    {
        $this->leadService->revertStatus($lead);

        return back()->with('success', 'Status lead berhasil dikembalikan');
    }
}
