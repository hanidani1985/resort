<?php

use App\Models\Service;
use App\Models\ServicePricingRule;
use App\Models\Site;
use App\Services\PriceResolver;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('selects the highest priority matching rule', function () {
    $site = Site::create([
        'host' => 'test.local',
        'name' => 'Test Site',
        'is_active' => true,
    ]);

    $service = Service::create([
        'site_id' => $site->id,
        'category' => 'rentsumba',
        'name' => 'Test Service',
        'slug' => Str::slug('test-service'),
        'status' => 'active',
    ]);

    ServicePricingRule::create([
        'service_id' => $service->id,
        'tier' => 'public',
        'currency' => 'USD',
        'price_minor' => 1000,
        'priority' => 5,
        'active' => true,
    ]);

    ServicePricingRule::create([
        'service_id' => $service->id,
        'tier' => 'public',
        'currency' => 'USD',
        'price_minor' => 2500,
        'priority' => 10,
        'active' => true,
    ]);

    $resolver = app(PriceResolver::class);

    $quote = $resolver->quote($service, Carbon::now(), ['tier' => 'public', 'currency' => 'USD']);

    expect($quote)
        ->not()->toBeNull()
        ->and($quote['price_minor'])->toBe(2500);
});
