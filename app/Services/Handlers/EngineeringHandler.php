<?php

namespace App\Services\Handlers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;

class EngineeringHandler extends AbstractSupportHandler
{
    public function handle(
        Ticket $ticket
    ): void {
        $canHandle =
            $ticket->priority === TicketPriority::HIGH
            &&
            in_array(
                $ticket->category,
                [
                    TicketCategory::BUG,
                    TicketCategory::TECHNICAL,
                ],
                true
            );

        if ($canHandle) {
            $ticket->status = TicketStatus::RESOLVED;

            $this->log(sprintf(
                '[Engineering] Handling ticket %s: %s → Status: %s',
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            ));

            return;
        }

        $this->log(sprintf(
            '[Engineering] Cannot handle %s, passing to next...',
            $ticket->id
        ));

        $this->passToNext($ticket);
    }
}
