<?php
namespace App\Services;

use App\Domain\{FineCalculator, RentalInvoice, RentalPeriod};
use App\Exceptions\{InvalidRentalException, UnitNotAvailableException};
use App\Models\{HeavyEquipment, Operator, Rental};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RentalService
{
    public function create(array $d, int $userId): Rental
    {
        $unit = HeavyEquipment::findUnit((int) $d['equipment_id']);
        $op = Operator::findOrFail($d['operator_id']);

        if (!$unit || !$unit->isAvailable()) throw new UnitNotAvailableException('Unit tidak tersedia.');
        if (!$op->isAvailable()) throw new UnitNotAvailableException('Operator sedang bertugas.');
        if ($d['days'] < $unit->minimumDays()) {
            throw new InvalidRentalException("{$unit->typeLabel()} minimal disewa {$unit->minimumDays()} hari.");
        }

        $period = new RentalPeriod(Carbon::parse($d['start_date']), (int) $d['days']);

        return DB::transaction(function () use ($d, $unit, $op, $period, $userId) {
            $r = Rental::create([
                'equipment_id' => $unit->id, 'operator_id' => $op->id, 'customer_id' => $d['customer_id'],
                'user_id' => $userId, 'project_location' => $d['project_location'],
                'start_date' => $d['start_date'], 'days' => $period->getDays(), 'due_date' => $period->dueDate(),
                'rental_fee' => $unit->calculateRental($period->getDays()), // polymorphism
                'mobilization_fee' => $unit->mobilizationFee(),
            ]);
            $r->inspections()->create(['phase' => 'keluar', 'kondisi' => 'baik', 'catatan' => $d['catatan'] ?? null]);
            $unit->setStatus('disewa');
            $op->setStatus('bertugas');
            return $r;
        });
    }

    public function finish(Rental $r, array $d): RentalInvoice
    {
        if ($r->status === 'selesai') throw new InvalidRentalException('Penyewaan sudah selesai.');

        $unit = $r->equipment;
        $period = new RentalPeriod($r->start_date, $r->days);
        $late = $period->lateDays(Carbon::parse($d['returned_at']));

        $inv = new RentalInvoice((float) $r->rental_fee, (float) $r->mobilization_fee);
        $inv->setPenalty($unit->calculatePenalty($late));
        $inv->setDamageFee(FineCalculator::damageFee($d['kondisi']));

        DB::transaction(function () use ($r, $unit, $d, $late, $inv) {
            $r->update([
                'status' => 'selesai', 'returned_at' => $d['returned_at'], 'late_days' => $late,
                'penalty' => $inv->getPenalty(), 'damage_fee' => $inv->getDamageFee(), 'total' => $inv->total(),
            ]);
            $r->inspections()->create(['phase' => 'kembali', 'kondisi' => $d['kondisi'], 'catatan' => $d['catatan'] ?? null]);
            $unit->setStatus($d['kondisi'] === 'baik' ? 'tersedia' : 'perawatan');
            $r->operator->setStatus('tersedia');
        });
        return $inv;
    }
}
