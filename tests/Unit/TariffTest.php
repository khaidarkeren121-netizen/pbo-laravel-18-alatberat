<?php
namespace Tests\Unit;

use App\Models\{CraneUnit, ExcavatorUnit, HeavyEquipment};
use Tests\TestCase;

class TariffTest extends TestCase
{
    public function test_excavator_rental_and_weekly_discount(): void
    {
        $e = new ExcavatorUnit(['daily_rate' => 1000000]);
        $this->assertEquals(3000000, $e->calculateRental(3));
        $this->assertEquals(6300000, $e->calculateRental(7));
        $this->assertEquals(3 * 1000000 * 1.5, $e->calculatePenalty(3));
    }

    public function test_crane_overrides_tariff(): void
    {
        $c = new CraneUnit(['daily_rate' => 4000000, 'max_load_ton' => 25]);
        $this->assertEquals(12000000 + 25 * 50000 * 3, $c->calculateRental(3));
        $this->assertEquals(3, $c->minimumDays());
    }

    public function test_heavy_equipment_is_abstract(): void
    {
        $this->assertTrue((new \ReflectionClass(HeavyEquipment::class))->isAbstract());
    }
}
