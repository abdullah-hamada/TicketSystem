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

            $this->log(sprintf(
                '[BasicSupport] Handling ticket %s: %s → Status: %s',
                $ticket->id,
                $ticket->description,
                $ticket->status->value
            ));

            return;
        }

        $this->log(sprintf(
            '[BasicSupport] Cannot handle %s, passing to next...',
            $ticket->id
        ));

        $this->passToNext($ticket);
    }
}
