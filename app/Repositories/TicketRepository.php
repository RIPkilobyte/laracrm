<?php

namespace App\Repositories;

use App\Models\Ticket;
use Carbon\Carbon;

class TicketRepository
{
    public function getStatistics(string $period)
    {
        $now = Carbon::now();
        switch ($period) {
            case 'day':
                $start = $now->copy()->startOfDay();
                break;
            case 'week':
                $start = $now->copy()->startOfWeek();
                break;
            case 'month':
                $start = $now->copy()->startOfMonth();
                break;
            default:
                $start = $now->copy()->startOfDay();
        }
        return Ticket::where('created_at', '>=', $start)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();
    }

    public function filter(array $filters)
    {
        $query = Ticket::with('customer');
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['email'])) {
            $query->whereHas('customer', fn($q) => $q->where('email', $filters['email']));
        }
        if (!empty($filters['phone'])) {
            $query->whereHas('customer', fn($q) => $q->where('phone', $filters['phone']));
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        return $query->paginate(20);
    }
}
