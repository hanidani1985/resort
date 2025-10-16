<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseDataSheets extends Model
{
    protected $table = 'house_data_sheets';
    protected $fillable = [
        'url', 'house_id', 'type', 'size', 'max_occupancy',
        'bedroom_1', 'bedroom_2', 'bedroom_3',
        'bathroom_1', 'bathroom_2', 'bathroom_3',
        'view', 'd_beach', 'd_pool', 'd_restaurant', 'kitchen_type',
        'pool_size', 'garden_size', 'kitchen_equip', 'garden_equip',
        'gym', 'main_img', 'images', 'short_desc', 'long_desc',
        'vtour', 'seo_meta', 'roomtype_id'
    ];

    protected $casts = [
        'bedroom_1' => 'array', 'bedroom_2' => 'array', 'bedroom_3' => 'array',
        'kitchen_equip' => 'array', 'garden_equip' => 'array', 'images' => 'array',
        'seo_meta' => 'array',
    ];

    public function house()
    {
        return $this->hasOne(Resorts::class, 'id', 'house_id');
    }
}

/** type -> house types in house_types conf */
/** view -> views in house_views conf */
/** kitchen_type -> kitchen types in house_kitchen_types conf */
/** kitchen_equip -> kitchen equipments in house_kitchen_equipments conf */
/** garden_equip -> garden equipments in house_garden_equipments conf */
/** gym -> 0: Free, 1: Paid

/**
 * --> 'url',
 * --> 'house_id',
 * --> 'type',
 * --> 'size',
 * --> 'max_occupancy',
 * --> 'bedroom_1',
 * --> 'bedroom_2',
 * --> 'bedroom_3',
 * --> 'bathroom_1',
 * --> 'bathroom_2',
 * --> 'bathroom_3',
 * --> 'view',
 * --> 'd_beach',
 * --> 'd_pool',
 * --> 'd_restaurant',
 * --> 'kitchen_type',
 * --> 'pool_size',
 * --> 'garden_size',
 * --> 'kitchen_equip',
 * --> 'garden_equip',
 * --> 'gym',
 * --> 'main_img',
 * --> 'images',
 * --> 'short_desc',
 * --> 'long_desc',
 * --> 'seo_meta'
 * --> 'roomtype_id'
 * 'vtour', --> egyelőre off!!!
 */