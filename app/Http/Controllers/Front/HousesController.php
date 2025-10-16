<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\HouseDataSheets;
use Illuminate\Http\Request;

class HousesController extends Controller
{
    public function getHousePage($url)
    {
        $data = HouseDataSheets::whereUrl($url)->with('house')->first();
        if($data != null){
            return view('front.house-data', compact('data'));
        }
        return redirect()->back(); //404-re átrakni
    }
}
