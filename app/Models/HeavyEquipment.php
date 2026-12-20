<?php
namespace App\Models;

use App\Interfaces\RentalTariffInterface;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

// ABSTRACT: tidak bisa di-new langsung. Single-table inheritance pada tabel equipments.
abstract class HeavyEquipment extends Model implements RentalTariffInterface
{
    use HasStatus;

    protected $table = 'equipments';
    protected $guarded = [];

    const MAP = ['excavator' => ExcavatorUnit::class, 'crane' => CraneUnit::class];

    abstract public function typeLabel(): string;
    abstract public function mobilizationFee(): float;
    abstract public function specification(): string;
    abstract protected function penaltyMultiplier(): float;

    public function minimumDays(): int { return 1; }

    public function calculateRental(int $days): float
    {
        $total = $this->daily_rate * $days;
        return (float) ($days >= 7 ? $total * 0.9 : $total); // diskon 10% sewa >= 7 hari
    }

    public function calculatePenalty(int $lateDays): float
    {
        return (float) ($lateDays * $this->daily_rate * $this->penaltyMultiplier());
    }

    public function rentals() { return $this->hasMany(Rental::class, 'equipment_id'); }

    // FITUR UNIK: skor kesehatan unit dari 5 inspeksi pengembalian terakhir
    public function healthScore(): int
    {
        $map = ['baik' => 100, 'rusak ringan' => 60, 'rusak berat' => 20];
        $k = Inspection::where('phase', 'kembali')
            ->whereHas('rental', fn ($q) => $q->where('equipment_id', $this->id))
            ->latest('id')->limit(5)->pluck('kondisi');
        return $k->isEmpty() ? 100 : (int) round($k->map(fn ($x) => $map[$x])->avg());
    }

    public static function findUnit(int $id): ?self
    {
        $type = DB::table('equipments')->where('id', $id)->value('type');
        return $type ? self::MAP[$type]::find($id) : null;
    }

    public static function allUnits(bool $onlyAvailable = false)
    {
        $f = fn ($c) => $onlyAvailable ? $c::where('status', 'tersedia')->get() : $c::all();
        return $f(ExcavatorUnit::class)->concat($f(CraneUnit::class));
    }
}
