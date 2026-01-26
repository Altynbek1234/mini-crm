<?php

namespace App\Repositories;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository
{
    public function getStatistics(): array
    {
        return [
            'today' => Ticket::whereDate('created_at', Carbon::today())->count(),
            'week' => Ticket::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'month' => Ticket::whereMonth('created_at', Carbon::now()->month)->count(),
        ];
    }

    public function getFilteredTickets(array $filters): Collection
    {
        $query = Ticket::with(['customer', 'media']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['email'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('email', 'like', '%' . $filters['email'] . '%');
            });
        }

        if (!empty($filters['phone'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('phone', 'like', '%' . $filters['phone'] . '%');
            });
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }
}
