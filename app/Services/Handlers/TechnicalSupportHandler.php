<?php

namespace App\Services\Handlers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;

class TechnicalSupportHandler extends AbstractSupportHandler
{
    public function handle(
        Ticket $ticket
    ): void {
        $canHandle =
            in_array(
                $ticket->priority,
                [TicketPriority::LOW, TicketPriority::MEDIUM],
                true
            )
            &&
            in_array(
                $ticket->category,
                [TicketCategory::TECHNICAL, TicketCategory::BUG],
                true
            );

        if ($canHandle) {
            $ticket->status = TicketStatus::RESOLVED;

            echo sprintf(
                "[TechnicalSupport] Handling ticket %s: %s → Status: %s\n",
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            );

            return;
        }

        echo sprintf(
            "[TechnicalSupport] Cannot handle %s, passing to next...\n",
            $ticket->id
        );

        $this->passToNext($ticket);
    }
}
