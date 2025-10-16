<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\BookingChanels;
use App\Http\Controllers\Controller;

class BookingChanelsController extends Controller
{
    public function index(): View
    {
        if(Auth::user()->hasPermissionTo('bcn view')) {
            $chanels = BookingChanels::orderBy('name', 'ASC')->get();
            return view('dashboard.bookingchanels.index', compact('chanels'));
        }
        else{
            return redirect()->back();
        }
    }

    public function create(): View
    {
        if(Auth::user()->hasPermissionTo('bcn create')){
            return view('dashboard.bookingchanels.modals.create');
        }
        else{
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        if(Auth::user()->hasPermissionTo('bcn create')){
            $validated = $request->validate([
                'name' => ['required'],
            ]);
            $chanel = BookingChanels::create([
                'name' => $request->input('name'),
                'auto_collect' => $request->input('auto_collect'),
                'comission' => $request->input('comission'),
            ]);
            if($request->input('color') != null){
                $color = '#'.str_replace('#', '', $request->input('color'));
                $chanel->color = $color;
                $chanel->save();
            }
            return redirect()->route('booking-chanels.index')->with('status', $chanel->name.' - chanel created!');
        }
        else{
            return redirect()->back();
        }
    }

    public function edit(string $id): View
    {
        if(Auth::user()->hasPermissionTo('bcn view')){
            $chanel = BookingChanels::whereId($id)->first();
            return view('dashboard.bookingchanels.modals.edit', compact('chanel'));
        }
        else{
            return redirect()->back();
        }
    }

    public function update(Request $request, string $id)
    {
        if(Auth::user()->hasPermissionTo('bcn edit')){
            $validated = $request->validate([
                'name' => ['required'],
            ]);
            $chanel = BookingChanels::whereId($id)->first();
            $chanel->name = $request->input('name');
            $chanel->comission = $request->input('comission');
            $chanel->auto_collect = $request->input('auto_collect');
            if($request->input('color') != null){
                $color = '#'.str_replace('#', '', $request->input('color'));
                $chanel->color = $color;
            }
            $chanel->save();
            return redirect()->route('booking-chanels.index')->with('status', $chanel->name.' - chanel updated!');
        }
        else{
            return redirect()->back();
        }
    }

    public function destroyWarning(string $id): View
    {
        if(Auth::user()->hasPermissionTo('bcn delete')){
            $chanel = BookingChanels::whereId($id)->first();
            return view('dashboard.bookingchanels.modals.warning', compact('chanel'));
        }
        else{
            return redirect()->back();
        }
    }

    public function destroy(string $id)
    {
        if(Auth::user()->hasPermissionTo('bcn delete')){
            $chanel = BookingChanels::whereId($id)->first();
            $chanel->delete();
            return redirect()->route('booking-chanels.index')->with('status', $chanel->name.' - chanel delete!');
        }
        else{
            return redirect()->back();
        }
    }
}
