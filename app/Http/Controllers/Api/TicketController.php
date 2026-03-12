<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTicketRequest;
use App\Repositories\TicketRepository;
use App\Resources\Api\TicketResource;
use App\Services\TicketService;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticketService,
        protected TicketRepository $ticketRepository
    ) {}

    /**
     * @OA\Post(
     *     path="/api/tickets",
     *     summary="Создать заявку",
     *     @OA\RequestBody(...),
     *     @OA\Response(response=201, description="Заявка создана")
     * )
     */
    public function store(StoreTicketRequest $request)
    {
        try {
            $ticket = $this->ticketService->createTicket(
                $request->validated(),
                $request->file('files', [])
            );

            return new TicketResource($ticket);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function statistics(Request $request)
    {
        $period = $request->get('period', 'day');
        $stats = $this->ticketRepository->getStatistics($period);
        return response()->json($stats);
    }
}
