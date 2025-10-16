<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('house_data_sheets', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->integer('house_id');
            $table->integer('type')->default(0);
            $table->double('size')->default(0);
            $table->integer('max_occupancy')->default(0);
            $table->text('bedroom_1')->nullable(); //array
            $table->text('bedroom_2')->nullable(); //array
            $table->text('bedroom_3')->nullable(); //array
            $table->integer('bathroom_1')->default(0);
            $table->integer('bathroom_2')->default(0);
            $table->integer('bathroom_3')->default(0);
            $table->integer('view')->default(0);
            $table->double('d_beach')->default(0);
            $table->double('d_pool')->default(0);
            $table->double('d_restaurant')->default(0);
            $table->integer('kitchen_type')->default(0);
            $table->float('pool_size')->default(0);
            $table->float('garden_size')->default(0);
            $table->text('kitchen_equip')->nullable(); //array
            $table->text('garden_equip')->nullable(); //array
            $table->integer('gym')->default(0);
            $table->string('main_img')->nullable();
            $table->longText('images')->nullable(); //array
            $table->longText('short_desc')->nullable();
            $table->longText('long_desc')->nullable();
            $table->text('vtour')->nullable();
            $table->text('seo_meta')->nullable(); //array
            $table->string('roomtype_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('house_data_sheets');
    }
};
