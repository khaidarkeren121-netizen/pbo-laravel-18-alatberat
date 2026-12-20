<?php
namespace App\Models;

class CraneUnit extends HeavyEquipment
{
    protected static function booted(): void
    {
        static::addGlobalScope('type', fn ($q) => $q->where('type', 'crane'));
        static::creating(fn ($m) => $m->type = 'crane');
    }

    public function typeLabel(): string { return 'Crane'; }
    public function mobilizationFee(): float { return 5000000; }
    protected function penaltyMultiplier(): float { return 2.0; }
    public function minimumDays(): int { return 3; } // aturan bisnis: crane min. 3 hari

    public function calculateRental(int $days): float
    {
        return parent::calculateRental($days) + $this->max_load_ton * 50000 * $days;
    }

    public function specification(): string { return 'Kapasitas ' . $this->max_load_ton . ' ton'; }
}
