<?php

namespace App\Services\Handlers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;

class ManagementHandler extends AbstractSupportHandler
{
    public function handle(
        Ticket $ticket
    ): void {
        if ($ticket->priority === TicketPriority::CRITICAL) {
            $ticket->status = TicketStatus::ESCALATED;

            $this->log(sprintf(
                '[Management] Handling CRITICAL ticket %s: %s → Status: %s',
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            ));

            return;
        }

        $ticket->status = TicketStatus::ESCALATED;

        $this->log(sprintf(
            '[Management] Handling escalated ticket %s: %s → Status: %s',
            $ticket->id,
            $ticket->description,
            $ticket->status->value
        ));
    }
}
