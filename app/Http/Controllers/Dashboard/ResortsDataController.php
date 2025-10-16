<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use App\Models\Resorts;
use App\Models\Expenses;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Reservations;
use App\Models\ReservationsPrices;
use App\Http\Controllers\Controller;

class ResortsDataController extends Controller
{
    public function getResortData($id): View
    {
        $user = Auth::user();
        if($user->hasPermissionTo('resortdata view')){
            $resort = Resorts::whereId($id)->first();
            if($user->hasPermissionTo('resortdata create') || $resort->owner_id == $user->id){
                $rows = ReservationsPrices::whereResortId($id)->with('reservation')->wherePayed(0)->get()->sortByDesc('reservation.start_date');
                //$rows = ReservationsPrices::whereResortId($id)->with('reservation')->wherePayed(0)->orderBy('id', 'desc')->get();
                $reservPrices = ['income' => 0, 'tax' => 0, 'chn_comm' => 0, 'mng_comm' => 0, 'owner_prof' => 0, 'start' => 0];
                if(count($rows) > 0){
                    foreach($rows as $row){
                        if($row->reservation->is_checkout == 1){
                            $reservPrices['income'] += $row->price;
                            $reservPrices['tax'] += $row->tax;
                            $reservPrices['chn_comm'] += $row->chanel_comission;
                            $reservPrices['mng_comm'] += $row->managment_comission;
                            $reservPrices['owner_prof'] += $row->owner_profit;
                            $reservPrices['start'] = $row->reservation->start_date;
                        }
                    }
                }
                $expenses = Expenses::whereResortId($id)->wherePaid(0)->orderBy('id', 'asc')->get();
                return view('dashboard.resortdata.index', compact(['resort', 'reservPrices', 'expenses']));
            }
        }
        return redirect()->back();
    }

    public function createExpense($id): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $resort = Resorts::whereId($id)->first();
            return view('dashboard.resortdata.modals.create', compact('resort'));
        }
        return redirect()->back();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata create')) {
            $validated = $request->validate([
                'name' => ['required'],
                'price' => ['required'],
            ]);
            $row = Expenses::create([
                'resort_id' => $request->input('resort_id'),
                'name' => $request->input('name'),
                'price' => $request->input('price'),
            ]);
            return redirect()->route('resortdata.show', ['id' => $row->resort_id])->with('status', $row->name.' -> expense added!');
        }
        return redirect()->back();
    }

    public function edit($id): View
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata edit')) {
            $expense = Expenses::whereId($id)->first();
            if ($user->hasPermissionTo('resortdata edit')) {
                return view('dashboard.resortdata.modals.edit', compact('expense'));
            }
        }
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resortdata edit')) {
            $validated = $request->validate([
                'name' => ['required'],
                'price' => ['required'],
            ]);
            $row = Expenses::whereId($id)->first();
            $row->name = $request->input('name');
            $row->price = $request->input('price');
            $row->save();
            return redirect()->route('resortdata.show', ['id' => $row->resort_id])->with('status', $row->name.' -> expense updated!');
        }
        return redirect()->back();
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('resortdata delete')){
            $expense = Expenses::whereId($id)->first();
            return view('dashboard.resortdata.modals.warning', compact('expense'));
        }
        return redirect()->back();

    }

    public function destroy($id)
    {
        $row = Expenses::whereId($id)->first();
        $row->delete();
        return redirect()->route('resortdata.show', ['id' => $row->resort_id])->with('status', $row->name.' -> expense deleted!');
    }
}
