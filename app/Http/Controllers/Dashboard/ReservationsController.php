<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use Carbon\Carbon;
use App\Models\Resorts;
use Illuminate\View\View;
use App\Models\Reservations;
use Illuminate\Http\Request;
use App\Models\BookingChanels;
use App\Models\ReservationsPrices;
use App\Http\Controllers\Controller;
use phpDocumentor\Reflection\Types\Self_;

class ReservationsController extends Controller
{
    public function index($id, Request $request): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata view')) {
            $resort = Resorts::whereId($id)->first();
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            if ($user->hasPermissionTo('resortdata create') || $resort->owner_id == $user->id) {
                return view('dashboard.reservations.index', compact(['resort', 'chanels']));
            }
        }
        return redirect()->back();
    }

    public function indexList($id): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata edit')) {
            $resort = Resorts::whereId($id)->first();
            $events = Reservations::with(['chanel', 'prices', 'incomes'])->whereResortId($id)->orderBy('start_date', 'DESC')->paginate(50);
            return view('dashboard.reservations.list', compact(['resort', 'events']));
        }
        return redirect()->back();
    }

    public function create($id): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $resort = Resorts::whereId($id)->first();
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            return view('dashboard.reservations.modals.create', compact(['resort', 'chanels']));
        }
        return redirect()->back();
    }

    public function createWithDate(Request $request): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $resort = Resorts::whereId($request->input('resort'))->first();
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            $start = $request->input('start');
            return view('dashboard.reservations.modals.create', compact(['resort', 'chanels', 'start']));
        }
        return redirect()->back();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $validated = $request->validate([
                'start_date' => ['required'],
                'end_date' => ['required'],
                'chanel_id' => ['not_in:0'],
                'price' => ['required', 'not_in:0'],
            ]);
            $channel = BookingChanels::whereId($request->input('chanel_id'))->first();
            $status = 0;
            if($channel->auto_collect == 1): $status = 2; endif;
            $row = Reservations::create([
                'resort_id' => $request->input('resort_id'),
                'start_date' => $request->input('start_date'),
                'end_date' => $request->input('end_date'),
                'chanel_id' => $request->input('chanel_id'),
                'price' => $request->input('price'),
                'persons' => $request->input('persons'),
                'description' => $request->input('description'),
                'status' => $status
            ]);
            self::updateTaxAndCommissions($row->id, $row->price, $row->resort_id, $row->chanel_id);
            return redirect()->route('reservations.index', ['id' => $row->resort_id])->with('status', $row->start_date.'-'.$row->end_date.' -> reservation created!');
        }
        return redirect()->back();
    }

    public function edit(string $id): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata view')) {
            $event = Reservations::with(['resort', 'chanel', 'prices'])->whereId($id)->first();
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            if ($user->hasPermissionTo('resortdata view') || $event->resort->owner_id == $user->id) {
                return view('dashboard.reservations.modals.show', compact(['event', 'chanels']));
            }
        }
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'price' => ['required', 'not_in:0'],
        ]);
        $row = Reservations::whereId($id)->first();
        $row->chanel_id = $request->input('chanel_id');
        $row->description = $request->input('description');
        $row->price = $request->input('price');
        $row->status = $request->input('payed');
        $row->save();
        self::updateTaxAndCommissions($row->id, $row->price, $row->resort_id, $row->chanel_id);
        return redirect()->back()->with('status', '#'.$row->id.' -> reservation updated!');
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('resortdata delete')){
            $event = Reservations::whereId($id)->first();
            return view('dashboard.reservations.modals.warning', compact('event'));
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        ReservationsPrices::whereReservationId($id)->delete();
        $row = Reservations::whereId($id)->first();
        $row->delete();
        return redirect()->route('reservations.index-list', ['id' => $row->resort_id])->with('status', '#'.$id.' -> reservation deleted!');
    }
    public function updateDatesAjax(Request $request)
    {
        if (! Auth::user()->can('resortdata edit')) {
            abort(403);
        }

        $validated = $request->validate([
            'id' => ['required', 'exists:reservations,id'],
            'start' => ['required', 'date'],
            'end' => ['required', 'date'],
        ]);

        $reservation = Reservations::with('resort')->findOrFail($validated['id']);

        $reservation->start_date = Carbon::parse($validated['start'])->toDateString();
        $reservation->end_date = Carbon::parse($validated['end'])->toDateString();
        $reservation->save();

        self::updateTaxAndCommissions($reservation->id, $reservation->price, $reservation->resort_id, $reservation->chanel_id);

        return response()->json(['status' => 'ok']);
    }

    public function getEvent(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata view')) {
            $event = Reservations::with(['resort', 'chanel', 'prices'])->whereId($request->input('id'))->first();
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            if ($user->hasPermissionTo('resortdata view') || $event->resort->owner_id == $user->id) {
                return view('dashboard.reservations.modals.show', compact(['event', 'chanels']));
            }
        }
    }

    public function getEvents(Request $request)
    {
        $start = substr($request->input('start'), 0, 10); // Kezdődátum
        $end = substr($request->input('end'), 0, 10); // Befejeződátum
        $rows = Reservations::with('chanel')->whereResortId($request->input('resort'))->where('start_date', '<=', $end)->where('end_date', '>=', $start)->get();
        $events = [];
        if(count($rows) > 0) {
            foreach($rows as $row){
                $end_date = Carbon::parse($row->end_date)->addDay();
                $end_date = $end_date->toDateString();
                $data = ['id' => $row->id, 'title' => 'Persons: '.$row->persons.' | '.substr(str_replace('-', '.', $row->start_date), 5).'-'.substr(str_replace('-', '.', $row->end_date), 5), 'start' => $row->start_date, 'end' => $end_date, 'color' => $row->chanel->color];
                array_push($events, $data);
            }
        }
        return response()->json($events);
    }

    private static function updateTaxAndCommissions($id, $price, $resort_id, $chanel_id)
    {
        $total = $price;
        $resort = Resorts::whereId($resort_id)->first();
        $chanel = BookingChanels::whereId($chanel_id)->first();
        // calc TAX
        $tax = ($total * $resort->tax) / 100;
        $total -= $tax;
        // calc Chanel comission
        $chanel_comission = ($total * $chanel->comission) / 100;
        $total -= $chanel_comission;
        // calc Managment comissinóon
        $managment_comission = ($total * $resort->comission) / 100;
        $owner_ptofit = $total - $managment_comission;

        $row = ReservationsPrices::whereReservationId($id)->first();
        if($row == null){
            $row = new ReservationsPrices;
        }
        $row->reservation_id = $id;
        $row->resort_id = $resort_id;
        $row->price = $price;
        $row->tax = $tax;
        $row->chanel_comission = $chanel_comission;
        $row->managment_comission = $managment_comission;
        $row->owner_profit = $owner_ptofit;
        $row->save();
        return $row;
    }
}
