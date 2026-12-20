<?php
namespace App\Models;

class ExcavatorUnit extends HeavyEquipment
{
    protected static function booted(): void
    {
        static::addGlobalScope('type', fn ($q) => $q->where('type', 'excavator'));
        static::creating(fn ($m) => $m->type = 'excavator');
    }

    public function typeLabel(): string { return 'Excavator'; }
    public function mobilizationFee(): float { return 1500000; }
    protected function penaltyMultiplier(): float { return 1.5; }
    public function specification(): string { return 'Bucket ' . $this->bucket_capacity . ' m³'; }
}
