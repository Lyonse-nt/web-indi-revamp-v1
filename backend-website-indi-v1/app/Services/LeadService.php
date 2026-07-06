<?php

namespace App\Services;

use App\Models\Lead;

class LeadService
{
    protected $statusService;

    public function __construct(StatusTransitionService $statusService)
    {
        $this->statusService = $statusService;
    }

    public function updateStatus(Lead $lead, string $newStatus)
    {
        $oldStatus = $lead->status;
        
        $lead->update(['status' => $newStatus]);
        
        $this->statusService->logTransition($lead, 'status', $oldStatus, $newStatus);
        
        return $lead;
    }

    public function revertStatus(Lead $lead)
    {
        $previousStatus = $this->statusService->getPreviousStatus($lead, 'status');
        
        if ($previousStatus) {
            $lead->update(['status' => $previousStatus]);
        }
        
        return $lead;
    }
}
