<?php

use App\Services\VoucherSigner;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['services.vouchers.secret' => 'test-secret']);
});

it('rejects tampered tokens', function () {
    $signer = app(VoucherSigner::class);

    $token = $signer->sign([
        'booking_id' => 1,
        'exp' => Carbon::now()->addHour()->timestamp,
    ]);

    $tampered = $token.'abc';

    expect($signer->verify($tampered))->toBeNull();
});

it('rejects expired tokens', function () {
    $signer = app(VoucherSigner::class);

    $token = $signer->sign([
        'booking_id' => 1,
        'exp' => Carbon::now()->subMinute()->timestamp,
    ]);

    expect($signer->verify($token))->toBeNull();
});
