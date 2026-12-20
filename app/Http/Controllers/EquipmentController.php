<?php
namespace App\Http\Controllers;

use App\Models\HeavyEquipment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends CrudController
{
    protected function model(): string { return HeavyEquipment::class; }
    protected function prefix(): string { return 'equipment'; }
    protected function title(): string { return 'Unit Alat Berat'; }
    protected function filters(): array
    {
        return ['type' => ['excavator', 'crane'], 'status' => ['tersedia', 'disewa', 'perawatan']];
    }
    protected function fields(): array
    {
        return [
            'type' => ['Jenis', 'select', ['excavator', 'crane']], 'code' => ['Kode', 'text'], 'name' => ['Nama', 'text'],
            'daily_rate' => ['Tarif/hari', 'number'], 'bucket_capacity' => ['Bucket (m³, excavator)', 'number'],
            'max_load_ton' => ['Ton (crane)', 'number'], 'status' => ['Status', 'select', ['tersedia', 'disewa', 'perawatan']],
        ];
    }
    protected function columns(): array
    {
        return [
            'Kode' => fn ($u) => $u->code, 'Nama' => fn ($u) => $u->name, 'Jenis' => fn ($u) => $u->typeLabel(),
            'Spesifikasi' => fn ($u) => $u->specification(),
            'Tarif/hari' => fn ($u) => 'Rp ' . number_format($u->daily_rate, 0, ',', '.'),
            'Status' => fn ($u) => $u->status, 'Health' => fn ($u) => $u->healthScore() . '%',
        ];
    }
    protected function rows(Request $r)
    {
        return HeavyEquipment::allUnits()
            ->when($r->q, fn ($c, $s) => $c->filter(fn ($u) => str_contains(strtolower($u->name . $u->code), strtolower($s))))
            ->when($r->type, fn ($c, $t) => $c->where('type', $t))
            ->when($r->status, fn ($c, $s) => $c->where('status', $s))->values();
    }
    protected function find(int $id) { return HeavyEquipment::findUnit($id) ?? abort(404); }
    protected function persist(?int $id, array $d): void
    {
        if ($id) { unset($d['type']); $this->find($id)->update($d); }
        else { HeavyEquipment::MAP[$d['type']]::create($d); }
    }
    protected function rules(?int $id): array
    {
        return [
            'type' => 'required|in:excavator,crane', 'code' => ['required', Rule::unique('equipments', 'code')->ignore($id)],
            'name' => 'required|max:100', 'daily_rate' => 'required|numeric|min:0',
            'bucket_capacity' => 'nullable|numeric|min:0', 'max_load_ton' => 'nullable|integer|min:0',
            'status' => 'nullable|in:tersedia,disewa,perawatan',
        ];
    }
}
