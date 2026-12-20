@extends('layout')
@section('content')
@php $rp = fn($v) => 'Rp '.number_format($v,0,',','.'); @endphp
<h4>Laporan Rekapitulasi Penyewaan Selesai</h4>
<form class="row g-2 mb-3 no-print" method="get"><div class="col-auto"><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
<div class="col-auto"><input type="date" name="to" value="{{ $to }}" class="form-control"></div><div class="col-auto"><button class="btn btn-dark">Tampilkan</button> <button type="button" onclick="print()" class="btn btn-outline-dark">Cetak</button></div></form>
<table class="table table-bordered bg-white"><tr><th>Jenis</th><th>Jumlah</th><th>Sewa</th><th>Mobilisasi</th><th>Denda terlambat</th><th>Denda rusak</th><th>Total</th></tr>
@foreach($summary as $s)<tr><td>{{ $s->type }}</td><td>{{ $s->jumlah }}</td><td>{{ $rp($s->sewa) }}</td><td>{{ $rp($s->mob) }}</td><td>{{ $rp($s->denda) }}</td><td>{{ $rp($s->rusak) }}</td><td>{{ $rp($s->total) }}</td></tr>@endforeach
<tr class="fw-bold"><td>TOTAL</td><td>{{ $summary->sum('jumlah') }}</td><td colspan="4"></td><td>{{ $rp($summary->sum('total')) }}</td></tr></table>
<table class="table table-sm table-bordered bg-white"><tr><th>#</th><th>Pelanggan</th><th>Kembali</th><th>Telat</th><th>Total</th></tr>
@foreach($details as $d)<tr><td>{{ $d->id }}</td><td>{{ $d->customer->name }}</td><td>{{ $d->returned_at->format('d/m/Y') }}</td><td>{{ $d->late_days }} hr</td><td>{{ $rp($d->total) }}</td></tr>@endforeach</table>
@endsection
