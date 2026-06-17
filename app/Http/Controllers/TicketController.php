<?php

namespace App\Http\Controllers;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Models\Ticket;
use App\Services\TicketProcessor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketProcessor $ticketProcessor
    ) {
    }

    public function store(Request $request): JsonResponse
    {
        $ticket = new Ticket([
            'id' => $request->string('id')->toString(),
            'customer_name' => $request->string('customer_name')->toString(),
            'priority' => TicketPriority::from($request->string('priority')->toString()),
            'category' => TicketCategory::from($request->string('category')->toString()),
            'description' => $request->string('description')->toString(),
        ]);

        $this->ticketProcessor->process($ticket);

        return response()->json([
            'id' => $ticket->id,
            'customer_name' => $ticket->customer_name,
            'priority' => $ticket->priority->value,
            'category' => $ticket->category->value,
            'description' => $ticket->description,
            'status' => $ticket->status->value,
        ]);
    }
}
