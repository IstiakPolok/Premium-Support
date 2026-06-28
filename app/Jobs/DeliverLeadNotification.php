<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Support\LeadDeliveryService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class DeliverLeadNotification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(public int $leadId)
    {
        $this->onQueue('leads');
    }

    public function handle(LeadDeliveryService $deliveryService): void
    {
        $lead = Lead::find($this->leadId);

        if (!$lead) {
            return;
        }

        $deliveryService->deliver($lead);
    }
}
