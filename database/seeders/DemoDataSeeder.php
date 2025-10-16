<?php

namespace Database\Seeders;

use App\Http\Controllers\Dashboard\HouseDataController;
use App\Models\BookingChanels;
use App\Models\Reservations;
use App\Models\ReservationsPrices;
use App\Models\Resorts;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $developer = User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'TempPass!2024',
                'email_verified_at' => now(),
            ]
        );
        $developer->syncRoles(['Developer']);

        $owner = User::updateOrCreate(
            ['email' => 'owner@example.com'],
            [
                'name' => 'Test Owner',
                'password' => 'OwnerPass!2024',
                'email_verified_at' => now(),
            ]
        );
        $owner->syncRoles(['Owner']);

        $channel = BookingChanels::updateOrCreate(
            ['name' => 'Test OTA'],
            [
                'comission' => 10,
                'color' => '#ff8800',
                'auto_collect' => 0,
            ]
        );

        $slug = Str::slug('Demo House');
        if (Resorts::where('url', $slug)->exists()) {
            $slug .= '-demo';
        }

        $resort = Resorts::updateOrCreate(
            ['name' => 'Demo House'],
            [
                'number' => 101,
                'land_number' => 'LN-1001',
                'owner_id' => $owner->id,
                'tax' => 11,
                'comission' => 5,
                'trashold' => 0,
                'electric_m_number' => 'EM-5588',
                'url' => $slug,
            ]
        );

        app(HouseDataController::class)->updateOrCreate($resort);

        $reservation = Reservations::updateOrCreate(
            [
                'resort_id' => $resort->id,
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(3)->toDateString(),
                'chanel_id' => $channel->id,
            ],
            [
                'price' => 1500000,
                'persons' => 2,
                'description' => 'Demo booking created via seeds.',
                'status' => 1,
            ]
        );

        $total = (float) $reservation->price;
        $tax = ($total * $resort->tax) / 100;
        $afterTax = $total - $tax;
        $channelCommission = ($afterTax * $channel->comission) / 100;
        $afterChannel = $afterTax - $channelCommission;
        $managementCommission = ($afterChannel * $resort->comission) / 100;
        $ownerProfit = $afterChannel - $managementCommission;

        ReservationsPrices::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'resort_id' => $resort->id,
                'price' => $total,
                'tax' => $tax,
                'chanel_comission' => $channelCommission,
                'managment_comission' => $managementCommission,
                'owner_profit' => $ownerProfit,
                'payed' => 0,
            ]
        );
    }
}
