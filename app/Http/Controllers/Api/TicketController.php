<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        private TicketService $ticketService,
        private TicketRepository $ticketRepository
    ) {}

    public function store(StoreTicketRequest $request): JsonResponse
    {
        try {
            $ticket = $this->ticketService->createTicket($request->validated());

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $ticket->addMedia($file)->toMediaCollection('files');
                }
            }

            return response()->json([
                'message' => 'Ticket created successfully',
                'ticket' => new TicketResource($ticket)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating ticket',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    public function statistics(): JsonResponse
    {
        $statistics = $this->ticketRepository->getStatistics();
        return response()->json($statistics);
    }

    public function index(Request $request): JsonResponse
    {
        $tickets = $this->ticketRepository->getFilteredTickets($request->all());
        return response()->json(TicketResource::collection($tickets));
    }

    public function updateStatus(Ticket $ticket, Request $request): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,resolved'
        ]);

        $ticket->update([
            'status' => $request->status,
            'response_at' => $request->status === 'resolved' ? now() : null
        ]);

        return response()->json([
            'message' => 'Status updated successfully',
            'ticket' => new TicketResource($ticket)
        ]);
    }
    public function show(Ticket $ticket)
    {
        return new TicketResource($ticket);
    }
}
