<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\HouseDataSheets;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Helper\UrlSlugCreator;


class HouseDataController extends Controller
{
    public function edit($id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resort edit')) {
            $data = HouseDataSheets::whereId($id)->with('house')->first();
            return view('dashboard.housedata.edit', compact('data'));
        }
        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->hasPermissionTo('resort edit')) {
            $validated = $request->validate([
                'house_type' => ['required', 'not_in:0'],
                'property_size' => ['required', 'numeric', 'min:0', 'not_in:0'],
                'max_occupancy' => ['required', 'numeric', 'min:0', 'not_in:0'],
                'view' => ['required', 'not_in:0'],
                'kitchen_type' => ['required', 'not_in:0'],
                'd_beach' => ['required', 'numeric', 'min:0', 'not_in:0'],
                'd_pool' => ['required', 'numeric', 'min:0', 'not_in:0'],
                'd_restaurant' => ['required', 'numeric', 'min:0', 'not_in:0'],
                'pool_size' => ['numeric', 'min:0'],
                'garden_size' => ['numeric', 'min:0'],
            ]);

            $kitchen_equip = [];
            $garden_equip = [];
            if($request->has('kitchen_equip')){
                $kitchen_equip = array_keys($request->input('kitchen_equip'));
            }
            if($request->has('garden_equip')){
                $garden_equip = array_keys($request->input('garden_equip'));
            }

            $bedroom_1 = ['size' => $request->input('bedroom_size.1'), 'number' => $request->input('bed_number.1'), 'bed_type' => $request->input('bed_type.1')];
            $bedroom_2 = ['size' => $request->input('bedroom_size.2'), 'number' => $request->input('bed_number.2'), 'bed_type' => $request->input('bed_type.2')];
            $bedroom_3 = ['size' => $request->input('bedroom_size.3'), 'number' => $request->input('bed_number.3'), 'bed_type' => $request->input('bed_type.3')];
            $seo_meta = ['title' => $request->input('seo_title'), 'desc' => $request->input('seo_desc')];

            $row = HouseDataSheets::whereId($id)->with('house')->first();
            $row->type = $request->input('house_type');
            $row->size = $request->input('property_size');
            $row->max_occupancy = $request->input('max_occupancy');
            $row->view = $request->input('view');
            $row->kitchen_type = $request->input('kitchen_type');
            $row->d_beach = $request->input('d_beach');
            $row->d_pool = $request->input('d_pool');
            $row->d_restaurant = $request->input('d_restaurant');
            $row->pool_size = $request->input('pool_size');
            $row->garden_size = $request->input('garden_size');
            $row->bathroom_1 = $request->input('bathroom_type.1');
            $row->bathroom_2 = $request->input('bathroom_type.2');
            $row->bathroom_3 = $request->input('bathroom_type.3');
            $row->bedroom_1 = $bedroom_1;
            $row->bedroom_2 = $bedroom_2;
            $row->bedroom_3 = $bedroom_3;
            $row->kitchen_equip = $kitchen_equip;
            $row->garden_equip = $garden_equip;
            $row->short_desc = $request->input('short_desc');
            $row->long_desc = $request->input('long_desc');
            $row->seo_meta = $seo_meta;
            $row->roomtype_id = $request->input('roomtype_id');
            $row->save();

            //Main image
            if($request->input('main_image') != null){
                if($request->input('del_main_img') != 0){
                    $oldImage = $row->main_img;
                    self::frontImgDelete($oldImage);
                }
                $mainImagePath = $request->input('main_image');
                $img = self::tempImgCopy($mainImagePath);
                $row->main_img = $img;
                $row->save();
                self::tempImgDelete($img);
            }

            //Other images
            if($request->input('additional_images') != null){
                $additionalImages = json_decode($request->input('additional_images'), true);
                $images = [];
                foreach($additionalImages as $image){
                   $img = self::tempImgCopy($image);
                   array_push($images, $img);
                }
                $delImages = $images;
                $oldImages = $row->images;
                if($oldImages != null){
                    foreach ($images as $img){
                        array_push($oldImages, $img);
                    }
                    $row->images = $oldImages;
                }
                else{
                    $row->images = $images;
                }
                $row->save();
                foreach ($delImages as $img){
                    self::tempImgDelete($img);
                }
            }
            $deleteImages = json_decode($request->input('deleted_images'));
            if(count($deleteImages) > 0){
                $oldImages = $row->images;
                $newImages = array_diff($oldImages,$deleteImages);
                $row->images = $newImages;
                $row->save();
                foreach($deleteImages as $img){
                    self::frontImgDelete($img);
                }
            }
            return redirect()->route('housedata.edit', $row->house_id)->with('status', $row->house->name.' - House data update!');
        }
        return redirect()->back();
    }

    public function updateOrCreate($data)
    {
        $slug_creator = new UrlSlugCreator();
        $url = $slug_creator->url_slug($data->name);
        $url_count = HouseDataSheets::whereUrl($url)->where('house_id', '!=', $data->id)->count();
        if($url_count > 0){
            $url .= '-'.$url_count;
        }
        $row = HouseDataSheets::whereHouseId($data->id)->first();
        if($row != null) {
            $row->url = $url;
            $row->save();
        }
        else{
            $bedroom_data = ['size' => 0, 'number' => 0, 'bed_type' => 0];
            $seo_meta = ['title' => '', 'desc' => ''];
            $row = new HouseDataSheets;
            $row->url = $url;
            $row->house_id = $data->id;
            $row->bedroom_1 = $bedroom_data;
            $row->bedroom_2 = $bedroom_data;
            $row->bedroom_3 = $bedroom_data;
            $row->seo_meta = $seo_meta;
            $row->save();
        }
    }

    public function imgUpload(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('temp', $filename, 'public');
            return response()->json([
                'temp_path' => $path,
                'url' => Storage::url($path)
            ]);
        }
        return response()->json(['error' => 'Hiba történt!'], 400);
    }

    public function imgDelete(Request $request)
    {
        $imagePath = $request->input('image');
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
            return response()->json(['success' => 'Fájl törölve']);
        }
        return 1;
    }

    private static function tempImgCopy($img)
    {
        $sourcePath = storage_path('app/public/'.$img);
        $imgName = str_replace('temp/', '', $img);
        $destinationPath = public_path('front/images/houses/'.$imgName);

        $destinationDir = public_path('front/images/houses');
        if (!file_exists($destinationDir)) {
            mkdir($destinationDir, 0777, true);
        }
        File::copy($sourcePath, $destinationPath);
        return $imgName;
    }

    private static function tempImgDelete($img)
    {
        $imgPath = storage_path('app/public/temp/'.$img);
        if (File::exists($imgPath)): File::delete($imgPath); endif;
    }

    private static function frontImgDelete($img)
    {
        $imgPath = public_path('front/images/houses/'.$img);
        if (File::exists($imgPath)): File::delete($imgPath); endif;
    }
}
