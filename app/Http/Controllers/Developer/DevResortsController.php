<?php

namespace App\Http\Controllers\Developer;

use App\Models\Resorts;
use Illuminate\Http\Request;
use App\Models\HouseDataSheets;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Helper\UrlSlugCreator;

class DevResortsController extends Controller
{
    public function createDataRows()
    {
        $rows = Resorts::orderBy('id', 'ASC')->get();
        $slug_creator = new UrlSlugCreator();
        foreach ($rows as $row)
        {
            $dataRow = HouseDataSheets::whereHouseId($row->id)->first();
            if($dataRow == null){
                $url = $slug_creator->url_slug($row->name);
                $url_count = HouseDataSheets::whereUrl($url)->count();
                if($url_count > 0){
                    $url .= '-'.$url_count;
                }
                $bedroom_data = ['size' => 0, 'number' => 0, 'bed_type' => 0];
                $seo_meta = ['title' => '', 'desc' => ''];
                $dataRow = new HouseDataSheets;
                $dataRow->url = $url;
                $dataRow->house_id = $row->id;
                $dataRow->bedroom_1 = $bedroom_data;
                $dataRow->bedroom_2 = $bedroom_data;
                $dataRow->bedroom_3 = $bedroom_data;
                $dataRow->seo_meta = $seo_meta;
                $dataRow->save();
                echo $row->name." - row created."."\n";
            }
        }
        echo 'Process DONE!';
    }
}
