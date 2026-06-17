<?php

namespace App\Services\Handlers;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Support\Facades\Log;

abstract class AbstractSupportHandler implements SupportHandler
{
    protected ?SupportHandler $nextHandler = null;

    public function setNext(
        SupportHandler $handler
    ): SupportHandler {
        $this->nextHandler = $handler;

        return $handler;
    }

    protected function log(string $message): void
    {
        Log::info($message);
    }

    protected function passToNext(
        Ticket $ticket
    ): void {
        if ($this->nextHandler) {
            $this->nextHandler->handle($ticket);

            return;
        }

        $ticket->status = TicketStatus::ESCALATED;

        $this->log(sprintf(
            'Ticket %s reached end of chain unhandled → Status: %s',
            $ticket->id,
            $ticket->status->value
        ));
    }
}
