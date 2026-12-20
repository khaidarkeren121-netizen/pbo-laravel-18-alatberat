<?php
namespace App\Http\Controllers;

use App\Models\Operator;

class OperatorController extends CrudController
{
    protected function model(): string { return Operator::class; }
    protected function prefix(): string { return 'operators'; }
    protected function title(): string { return 'Operator'; }
    protected function searchable(): array { return ['name', 'license_no']; }
    protected function filters(): array { return ['status' => ['tersedia', 'bertugas']]; }
    protected function fields(): array
    {
        return ['name' => ['Nama', 'text'], 'phone' => ['Telepon', 'text'], 'license_no' => ['No. SIO', 'text'],
                'status' => ['Status', 'select', ['tersedia', 'bertugas']]];
    }
    protected function rules(?int $id): array
    {
        return ['name' => 'required|max:100', 'phone' => 'required|max:20', 'license_no' => 'required|max:50', 'status' => 'required|in:tersedia,bertugas'];
    }
}
