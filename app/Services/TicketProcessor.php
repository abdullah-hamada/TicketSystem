<?php

namespace App\Services;

use App\Services\Handlers\BasicSupportHandler;
use App\Services\Handlers\SupportHandler;
use App\Services\Handlers\EngineeringHandler;
use App\Services\Handlers\ManagementHandler;
use App\Services\Handlers\TechnicalSupportHandler;
use App\Models\Ticket;

class TicketProcessor
{
    private SupportHandler $supportHandler;

    public function __construct()
    {
        $basic = new BasicSupportHandler();
        $technical = new TechnicalSupportHandler();
        $engineering = new EngineeringHandler();
        $management = new ManagementHandler();

        $basic
            ->setNext($technical)
            ->setNext($engineering)
            ->setNext($management);

        $this->supportHandler = $basic;
    }

    public function process(
        Ticket $ticket
    ): void {
        $this->supportHandler->handle($ticket);
    }
}
