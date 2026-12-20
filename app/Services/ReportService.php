<?php
namespace App\Services;

use App\Models\Rental;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function summary(string $from, string $to)
    {
        return DB::table('rentals')->join('equipments', 'equipments.id', '=', 'rentals.equipment_id')
            ->where('rentals.status', 'selesai')->whereBetween('returned_at', [$from, $to])
            ->selectRaw('equipments.type, count(*) jumlah, sum(rental_fee) sewa, sum(mobilization_fee) mob, sum(penalty) denda, sum(damage_fee) rusak, sum(total) total')
            ->groupBy('equipments.type')->get();
    }

    public function details(string $from, string $to)
    {
        return Rental::with(['customer', 'operator'])->where('status', 'selesai')
            ->whereBetween('returned_at', [$from, $to])->orderBy('returned_at')->get();
    }
}
