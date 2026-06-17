<?php

namespace App\Services\Handlers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;

class BasicSupportHandler extends AbstractSupportHandler
{
    public function handle(
        Ticket $ticket
    ): void {
        if (
            $ticket->priority === TicketPriority::LOW ||
            $ticket->category === TicketCategory::ACCOUNT
        ) {
            $ticket->status = TicketStatus::RESOLVED;

            echo sprintf(
                "[BasicSupport] Handling ticket %s: %s → Status: %s\n",
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            );

            return;
        }

        echo sprintf(
            "[BasicSupport] Cannot handle %s, passing to next...\n",
            $ticket->id
        );

        $this->passToNext($ticket);
    }
}
