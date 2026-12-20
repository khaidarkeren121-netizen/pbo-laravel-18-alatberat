<?php
namespace App\Services;

use App\Models\{HeavyEquipment, Rental};

class DashboardService
{
    public function stats(): array
    {
        $units = HeavyEquipment::allUnits();
        return [
            'total' => $units->count(),
            'tersedia' => $units->where('status', 'tersedia')->count(),
            'disewa' => $units->where('status', 'disewa')->count(),
            'perawatan' => $units->where('status', 'perawatan')->count(),
            'aktif' => Rental::where('status', 'berjalan')->count(),
            'terlambat' => Rental::where('status', 'berjalan')->whereDate('due_date', '<', today())->count(),
            'pendapatan' => (float) Rental::where('status', 'selesai')->whereMonth('returned_at', now()->month)->whereYear('returned_at', now()->year)->sum('total'),
            'perhatian' => $units->filter(fn ($u) => $u->healthScore() < 70)->values(),
            'terbaru' => Rental::with('customer')->latest()->limit(5)->get(),
        ];
    }
}
