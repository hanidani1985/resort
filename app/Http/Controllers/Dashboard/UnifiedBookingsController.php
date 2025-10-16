<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Reservations;
use App\Models\Service;
use App\Models\ServiceBooking;
use App\Models\Resorts;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UnifiedBookingsController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $filters = [
            'type' => $request->input('type'),
            'status' => $request->input('status'),
            'house_id' => $request->input('house_id'),
            'site_id' => $request->input('site_id'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
        $viewType = $request->input('view', 'list');

        $houses = Resorts::orderBy('name')->get();
        $sites = Site::orderBy('name')->get();
        $services = Service::with('site')->orderBy('name')->get();

        if ($viewType === 'calendar') {
            return view('dashboard.bookings.calendar', [
                'filters' => $filters,
                'houses' => $houses,
                'sites' => $sites,
                'services' => $services,
            ]);
        }

        $bookings = $this->getRoomReservations($filters)
            ->merge($this->getServiceBookings($filters))
            ->sortByDesc('start_at')
            ->values();

        return view('dashboard.bookings.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'houses' => $houses,
            'sites' => $sites,
            'services' => $services,
        ]);
    }

    protected function authorizeAccess(): void
    {
        if (! Auth::user()->can('view_unified_bookings')) {
            abort(403);
        }
    }

    protected function getRoomReservations(array $filters)
    {
        $query = Reservations::query()
            ->with(['resort', 'chanel'])
            ->select('id', 'resort_id', 'start_date', 'end_date', 'status', 'description', 'price', 'created_at');

        if ($filters['house_id']) {
            $query->where('resort_id', $filters['house_id']);
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['from']) {
            $query->whereDate('start_date', '>=', $filters['from']);
        }

        if ($filters['to']) {
            $query->whereDate('end_date', '<=', $filters['to']);
        }

        $reservations = $query->get()->map(function ($reservation) {
            return [
                'type' => 'room',
                'id' => $reservation->id,
                'start_at' => $reservation->start_date,
                'end_at' => $reservation->end_date,
                'name' => $reservation->resort?->name ?? 'Unknown house',
                'site' => null,
                'status' => $reservation->status,
                'total_minor' => $reservation->price,
                'currency' => 'IDR',
                'notes' => $reservation->description,
                'meta' => [
                    'channel' => $reservation->chanel?->name,
                ],
            ];
        });

        return $reservations;
    }

    protected function getServiceBookings(array $filters)
    {
        $query = ServiceBooking::query()
            ->with(['service.site'])
            ->select('id', 'service_id', 'status', 'total_minor', 'currency', 'notes', 'created_at');

        if ($filters['site_id']) {
            $query->whereHas('service', function ($q) use ($filters) {
                $q->where('site_id', $filters['site_id']);
            });
        }

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }

        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        $bookings = $query->get()->map(function ($booking) {
            return [
                'type' => 'service',
                'id' => $booking->id,
                'start_at' => $booking->created_at,
                'end_at' => $booking->created_at,
                'name' => $booking->service?->name ?? 'Unknown service',
                'site' => $booking->service?->site?->name,
                'status' => $booking->status,
                'total_minor' => $booking->total_minor,
                'currency' => $booking->currency,
                'notes' => $booking->notes,
                'meta' => [],
            ];
        });

        return $bookings;
    }
}
