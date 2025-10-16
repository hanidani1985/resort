<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use App\Models\User;
use App\Models\Resorts;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\HouseDataSheets;
use App\Http\Controllers\Controller;

class ResortsController extends Controller
{
    public function index(): View
    {
        if(Auth::user()->hasPermissionTo('resort view')) {
            $resorts = Resorts::with(['owner', 'dataSheet'])->orderBy('number', 'ASC')->get();
            return view('dashboard.resorts.index', compact('resorts'));
        }
        else{
            return redirect()->back();
        }
    }

    public function create(): View
    {
        if(Auth::user()->hasPermissionTo('resort create')){
            $users = User::role('Owner')->orderBy('name', 'ASC')->get();
            return view('dashboard.resorts.modals.create', compact('users'));
        }
        else{
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasPermissionTo('resort create')){
            $validated = $request->validate([
                'resort_name' => ['required', 'unique:resorts,name'],
                'owner' => ['required', 'not_in:0'],
            ]);
            $resort = Resorts::create([
                'number' => $request->input('resort_number'),
                'land_number' => $request->input('resort_land_number'),
                'name' => $request->input('resort_name'),
                'owner_id' => $request->input('owner'),
                'tax' => $request->input('tax'),
                'comission' => $request->input('comission'),
                'trashold' => $request->input('trashold'),
                'electric_m_number' => $request->input('electric_m_number'),
                'url' => 'asd'
            ]);

            // Create house data sheet
            $sheetClass = new HouseDataController();
            $sheetClass->updateOrCreate($resort);
            return redirect()->route('houses.index')->with('status', $resort->name.' - resort created!');
        }
        else{
            return redirect()->back();
        }
    }

    public function edit(string $id): View
    {
        if(Auth::user()->hasPermissionTo('resort view')){
            $resort = Resorts::whereId($id)->first();
            $users = User::role('Owner')->orderBy('name', 'ASC')->get();
            return view('dashboard.resorts.modals.edit', compact(['resort', 'users']));
        }
        else{
            return redirect()->back();
        }
    }

    public function update(Request $request, string $id)
    {
        if(Auth::user()->hasPermissionTo('resort edit')){
            $validated = $request->validate([
                'resort_name' => ['required', 'unique:resorts,name,'.$id],
                'owner' => ['required', 'not_in:0'],
            ]);
            $resort = Resorts::whereId($id)->first();
            $resort->number = $request->input('resort_number');
            $resort->land_number = $request->input('resort_land_number');
            $resort->name = $request->input('resort_name');
            $resort->owner_id = $request->input('owner');
            $resort->tax = $request->input('tax');
            $resort->comission = $request->input('comission');
            $resort->trashold = $request->input('trashold');
            $resort->electric_m_number = $request->input('electric_m_number');
            $resort->url = 'asd';
            $resort->save();

            // Update house data sheet
            $sheetClass = new HouseDataController();
            $sheetClass->updateOrCreate($resort);
            return redirect()->route('houses.index')->with('status', $resort->name.' - resort updated!');
        }
        else{
            return redirect()->back();
        }
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('resort delete')){
            $resort = Resorts::whereId($id)->first();
            return view('dashboard.resorts.modals.warning', compact('resort'));
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        if(Auth::user()->hasPermissionTo('resort delete')){
            $resort = Resorts::whereId($id)->first();
            $resort->delete();
            //todo rows delete
            return redirect()->route('resorts.index')->with('status', $resort->name.' - resort delete!');
        }
        else{
            return redirect()->back();
        }
    }
}
