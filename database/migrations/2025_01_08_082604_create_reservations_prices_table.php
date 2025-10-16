<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('reservation_id');
            $table->integer('resort_id');
            $table->double('price')->nullable();
            $table->double('tax')->nullable();
            $table->double('chanel_comission')->nullable();
            $table->double('managment_comission')->nullable();
            $table->double('owner_profit')->nullable();
            $table->integer('payed')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations_prices');
    }
};
