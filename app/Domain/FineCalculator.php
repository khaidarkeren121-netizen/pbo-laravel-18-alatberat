<?php
namespace App\Domain;

final class FineCalculator
{
    public static function damageFee(string $kondisi): float
    {
        return match ($kondisi) {
            'baik' => 0,
            'rusak ringan' => 500000,
            'rusak berat' => 2000000,
            default => throw new \App\Exceptions\InvalidRentalException('Kondisi tidak dikenal.'),
        };
    }
}
