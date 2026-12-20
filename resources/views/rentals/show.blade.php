@extends('layout')
@section('content')
@php $rp = fn($v) => 'Rp '.number_format($v,0,',','.'); @endphp
<h4>Penyewaan #{{ $rental->id }} <span class="badge bg-secondary">{{ $rental->status }}</span> <button onclick="print()" class="btn btn-sm btn-outline-dark no-print">Cetak</button></h4>
<div class="row"><div class="col-md-6"><div class="card card-body mb-3">
<p><b>Pelanggan:</b> {{ $rental->customer->name }} - {{ $rental->project_location }}</p>
<p><b>Unit:</b> {{ $rental->equipment?->typeLabel() }} {{ $rental->equipment?->name }} (health {{ $rental->equipment?->healthScore() }}%)</p>
<p><b>Operator:</b> {{ $rental->operator->name }}</p>
<p><b>Periode:</b> {{ $rental->start_date->format('d/m/Y') }} s/d {{ $rental->due_date->format('d/m/Y') }} ({{ $rental->days }} hari)</p><hr>
<p>Biaya sewa: {{ $rp($rental->rental_fee) }}</p><p>Mobilisasi: {{ $rp($rental->mobilization_fee) }}</p>
@if($rental->status=='selesai')<p>Denda terlambat ({{ $rental->late_days }} hari): {{ $rp($rental->penalty) }}</p><p>Denda kerusakan: {{ $rp($rental->damage_fee) }}</p><h5>Total: {{ $rp($rental->total) }}</h5>@endif
<hr><b>Riwayat inspeksi</b>@foreach($rental->inspections as $i)<div>[{{ $i->phase }}] {{ $i->kondisi }} - {{ $i->catatan ?: '-' }}</div>@endforeach</div></div>
@if($rental->status=='berjalan')<div class="col-md-6 no-print"><form method="post" action="{{ route('rentals.return',$rental) }}" class="card card-body">@csrf
<h6>Pengembalian & Inspeksi</h6><label>Tanggal kembali</label><input type="date" name="returned_at" value="{{ date('Y-m-d') }}" class="form-control mb-2" required>
<label>Kondisi</label><select name="kondisi" class="form-select mb-2"><option>baik</option><option>rusak ringan</option><option>rusak berat</option></select>
<label>Catatan</label><textarea name="catatan" class="form-control mb-2"></textarea><button class="btn btn-warning">Proses Pengembalian</button></form></div>@endif</div>
@endsection
