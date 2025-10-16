<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\ReservationCheckOutIncomes;
use Auth;
use App\Models\Reservations;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReservationsCheckOutController extends Controller
{
    public function create($eventId)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $data = Reservations::whereId($eventId)->with('resort')->first();
            return view('dashboard.reservationscheckout.modals.create', compact('data'));
        }
        return redirect()->back();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $services = [];
            $serviceRows = $request->input('service', []);
            if (!empty($serviceRows)) {
                foreach ($serviceRows as $k => $service) {
                    $priceValue = $request->input('price.'.$k, 0);
                    if (!empty($service) && $service != 0) {
                        $services[] = [
                            'service' => $service,
                            'price' => (float) $priceValue,
                        ];
                    }
                }
            }
            $reservation = Reservations::whereId($request->input('event_id'))->first();
            $reservation->is_checkout = 1;
            $reservation->save();

            $row = new ReservationCheckOutIncomes;
            $row->reservation_id = $request->input('event_id');
            $row->resort_id = $reservation->resort_id;
            $row->services = $services;
            $row->save();
            return redirect()->route('reservations.index-list', ['id' => $reservation->resort_id])->with('status', '#'.$reservation->id.' - Reservetion checked out!');
        }
        return redirect()->back();
    }

    public function edit($id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata edit')) {
            $data = ReservationCheckOutIncomes::whereId($id)->with(['resort', 'reservation'])->first();
            return view('dashboard.reservationscheckout.modals.edit', compact('data'));
        }
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata edit')) {
            $services = [];
            $serviceRows = $request->input('service', []);
            if (!empty($serviceRows)) {
                foreach ($serviceRows as $k => $service) {
                    $priceValue = $request->input('price.'.$k, 0);
                    if (!empty($service) && $service != 0) {
                        $services[] = [
                            'service' => $service,
                            'price' => (float) $priceValue,
                        ];
                    }
                }
            }
            $row = ReservationCheckOutIncomes::whereId($id)->first();
            $row->services = $services;
            $row->save();
            return redirect()->route('reservations.index-list', ['id' => $row->resort_id])->with('status', '#'.$row->reservation_id.' - Check out update!');
        }
        return redirect()->back();
    }

    public function destroyWarning($id)
    {
        if(Auth::user()->hasPermissionTo('resortdata delete')){
            $data = ReservationCheckOutIncomes::whereReservationId($id)->first();
            return view('dashboard.reservationscheckout.modals.warning', compact('data'));
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        $event = Reservations::whereId($id)->first();
        $event->is_checkout = 0;
        $event->save();
        $checkout = ReservationCheckOutIncomes::whereReservationId($id)->first();
        $checkout->delete();
        return redirect()->route('reservations.index-list', ['id' => $event->resort_id])->with('status', '#'.$id.' -> reservation checkout deleted!');
    }

    public function getIncomeRow(Request $request)
    {
        $rowId = $request->input('row_id');
        return view('dashboard.reservationscheckout.ajax.income-row', compact('rowId'));
    }
}
