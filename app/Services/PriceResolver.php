<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServicePricingRule;
use Carbon\Carbon;

class PriceResolver
{
    /**
     * Determine the best matching pricing rule for the given context.
     */
    public function quote(Service $service, Carbon $date, array $context = []): ?array
    {
        $tier = $context['tier'] ?? 'public';
        $currency = $context['currency'] ?? null;
        $locationPair = $context['location_pair'] ?? null;

        $rules = $service->pricingRules()
            ->where('active', true)
            ->orderByDesc('priority')
            ->get();

        $dayOfWeek = strtolower($date->format('D'));

        $candidate = null;

        foreach ($rules as $rule) {
            if (! $this->matchesTier($rule, $tier)) {
                continue;
            }

            if (! $this->matchesDateRange($rule, $date)) {
                continue;
            }

            if (! $this->matchesDayOfWeek($rule, $dayOfWeek)) {
                continue;
            }

            if (! $this->matchesLocationPair($rule, $locationPair)) {
                continue;
            }

            if ($currency && $rule->currency !== $currency) {
                continue;
            }

            if (! $candidate || $rule->priority > $candidate->priority) {
                $candidate = $rule;
            }
        }

        if (! $candidate) {
            return null;
        }

        return [
            'price_minor' => $candidate->price_minor,
            'currency' => $candidate->currency,
            'tax_rate' => $candidate->tax_rate,
            'rule_id' => $candidate->id,
        ];
    }

    private function matchesTier(ServicePricingRule $rule, string $tier): bool
    {
        if ($rule->tier === $tier) {
            return true;
        }

        // Public rules act as fallback when nothing else matches the requested tier.
        return $rule->tier === 'public' && $tier !== 'public';
    }

    private function matchesDateRange(ServicePricingRule $rule, Carbon $date): bool
    {
        if ($rule->date_start && $date->lt($rule->date_start)) {
            return false;
        }

        if ($rule->date_end && $date->gt($rule->date_end)) {
            return false;
        }

        return true;
    }

    private function matchesDayOfWeek(ServicePricingRule $rule, string $dayOfWeek): bool
    {
        $days = $rule->days_of_week_json ?? [];

        if (empty($days)) {
            return true;
        }

        return in_array($dayOfWeek, array_map('strtolower', $days), true);
    }

    private function matchesLocationPair(ServicePricingRule $rule, ?array $locationPair): bool
    {
        $rulePair = $rule->location_pair_json ?? null;

        if (! $rulePair) {
            return true;
        }

        if (! $locationPair) {
            return false;
        }

        return ($rulePair['start'] ?? null) === ($locationPair['start'] ?? null)
            && ($rulePair['end'] ?? null) === ($locationPair['end'] ?? null);
    }
}
