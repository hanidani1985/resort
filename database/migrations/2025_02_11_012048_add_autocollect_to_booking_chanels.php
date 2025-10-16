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
        Schema::table('booking_chanels', function (Blueprint $table) {
            $table->integer('auto_collect')->default(0)->nullable()->after('comission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking_chanels', function (Blueprint $table) {
            $table->dropColumn('auto_collect');
        });
    }
};
