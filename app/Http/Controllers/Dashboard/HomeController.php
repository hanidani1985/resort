<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use App\Models\Resorts;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        if($user->hasRole('Developer') || $user->hasRole('Admin') || $user->hasRole('Manager')){
            $resorts = Resorts::orderBy('number', 'ASC')->get();
            return view('dashboard.index-admin', compact('resorts'));
        }
        return view('dashboard.index');
    }
}
