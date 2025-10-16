<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Resorts;
use App\Models\Reservations;
use App\Models\ServiceSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class CalendarController extends Controller
{
    public function events(Request $request)
    {
        if (! Auth::user()->can('view_unified_bookings')) {
            abort(403);
        }

        $start = $request->date('start');
        $end = $request->date('end');

        $resortId = $request->input('house_id');
        $siteId = $request->input('site_id');
        $serviceId = $request->input('service_id');

        $roomEvents = $this->roomReservations($start, $end, $resortId);
        $serviceEvents = $this->serviceSessions($start, $end, $siteId, $serviceId);

        return Response::json($roomEvents->merge($serviceEvents)->values());
    }

    private function roomReservations($start, $end, $resortId)
    {
        $query = Reservations::query()
            ->with('resort')
            ->where('start_date', '<=', $end)
            ->where('end_date', '>=', $start);

        if ($resortId) {
            $query->where('resort_id', $resortId);
        }

        return $query->get()->map(function ($reservation) {
            $end = $reservation->end_date ? $reservation->end_date.' 23:59:59' : null;

            return [
                'type' => 'room',
                'id' => 'room-'.$reservation->id,
                'title' => $reservation->resort?->name.' ('.$reservation->persons.' pax)',
                'start' => $reservation->start_date,
                'end' => $end,
                'resource' => $reservation->resort?->name,
                'meta' => [
                    'house_id' => $reservation->resort_id,
                ],
            ];
        });
    }

    private function serviceSessions($start, $end, $siteId, $serviceId)
    {
        $query = ServiceSession::query()
            ->with('service.site')
            ->whereBetween('starts_at', [$start, $end]);

        if ($siteId) {
            $query->whereHas('service', function ($q) use ($siteId) {
                $q->where('site_id', $siteId);
            });
        }

        if ($serviceId) {
            $query->where('service_id', $serviceId);
        }

        return $query->with('bookings')->get()->map(function ($session) {
            $service = $session->service;
            $bookingId = optional($session->bookings->first())->id;
            return [
                'type' => 'service',
                'id' => 'service-'.$session->id,
                'title' => $service?->name ?? 'Service session',
                'start' => optional($session->starts_at)->toIso8601String(),
                'end' => optional($session->ends_at)->toIso8601String(),
                'resource' => $service?->category,
                'meta' => [
                    'site_id' => $service?->site_id,
                    'booking_id' => $bookingId,
                ],
                'booking_id' => $bookingId,
            ];
        });
    }
}
