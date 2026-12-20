<?php
namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends CrudController
{
    protected function model(): string { return Customer::class; }
    protected function prefix(): string { return 'customers'; }
    protected function title(): string { return 'Pelanggan'; }
    protected function searchable(): array { return ['name', 'company', 'phone']; }
    protected function fields(): array
    {
        return ['name' => ['Nama', 'text'], 'company' => ['Perusahaan', 'text'], 'phone' => ['Telepon', 'text'], 'address' => ['Alamat', 'text']];
    }
    protected function rules(?int $id): array
    {
        return ['name' => 'required|max:100', 'company' => 'nullable|max:100', 'phone' => 'required|max:20', 'address' => 'nullable|max:255'];
    }
}
