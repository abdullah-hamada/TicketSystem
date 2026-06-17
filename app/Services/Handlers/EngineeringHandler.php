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

            echo sprintf(
                "[Engineering] Handling ticket %s: %s → Status: %s\n",
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            );

            return;
        }

        echo sprintf(
            "[Engineering] Cannot handle %s, passing to next...\n",
            $ticket->id
        );

        $this->passToNext($ticket);
    }
}
