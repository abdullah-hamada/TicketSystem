<?php

namespace App\Services\Handlers;

use App\Models\Ticket;

interface SupportHandler
{
    public function setNext(
        SupportHandler $handler
    ): SupportHandler;

    public function handle(
        Ticket $ticket
    ): void;
}
