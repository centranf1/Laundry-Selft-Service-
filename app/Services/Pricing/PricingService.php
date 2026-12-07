<?php

namespace App\Services\Pricing;

use App\Models\Machine;
use App\Models\PricingRule;
use App\Models\Setting;
use InvalidArgumentException;

class PricingService
{
    public function calculate(Machine $machine, int $amount): array
    {
        $minimum = $this->settingInteger('pricing_minimum_amount', 0);
        $maximum = $this->settingInteger('pricing_maximum_amount', 0);
        $increment = $this->settingInteger('pricing_rounding_increment', 1);

        if ($amount < $minimum || ($maximum > 0 && $amount > $maximum)) {
            throw new InvalidArgumentException("Nominal harus antara {$minimum} dan {$maximum}.");
        }

        $roundedAmount = $this->roundAmount($amount, $increment);
        $roundedAmount = max($minimum, $roundedAmount);
        if ($maximum > 0) {
            $roundedAmount = min($maximum, $roundedAmount);
        }

        $rules = PricingRule::query()
            ->where('is_active', true)
            ->where(function ($query) use ($machine) {
                $query->where(function ($scope) {
                    $scope->whereNull('machine_id')
                        ->whereNull('category_id');
                })->orWhere('machine_id', $machine->id)
                    ->orWhere('category_id', $machine->category_id);
            })
            ->where('minimum_amount', '<=', $roundedAmount)
            ->where('maximum_amount', '>=', $roundedAmount)
            ->get()
            ->sort(function (PricingRule $left, PricingRule $right) use ($machine) {
                $scope = fn (PricingRule $rule): int => $rule->machine_id === $machine->id
                    ? 3
                    : ($rule->category_id === $machine->category_id ? 2 : 1);
                $scopeOrder = $scope($right) <=> $scope($left);

                return $scopeOrder !== 0 ? $scopeOrder : $right->priority <=> $left->priority;
            })
            ->values();

        $rule = $rules->first();
        if (! $rule) {
            throw new InvalidArgumentException('Belum ada tarif aktif yang cocok untuk nominal ini.');
        }

        return [
            'amount' => $roundedAmount,
            'duration_minutes' => $rule->duration_minutes,
            'rule_id' => $rule->id,
        ];
    }

    private function roundAmount(int $amount, int $increment): int
    {
        if ($increment <= 1) {
            return $amount;
        }

        return (int) (round($amount / $increment) * $increment);
    }

    private function settingInteger(string $key, int $default): int
    {
        $value = Setting::where('key', $key)->value('value');

        return $value === null || $value === '' ? $default : (int) $value;
    }
}
