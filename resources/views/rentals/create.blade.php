@extends('layout')
@section('content')
<h4>Penyewaan Baru</h4>
<form method="post" action="{{ route('rentals.store') }}" class="card card-body row g-3 mx-0">@csrf
<div class="col-md-6"><label>Pelanggan</label><select name="customer_id" class="form-select">@foreach($customers as $c)<option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->name }} {{ $c->company ? '('.$c->company.')' : '' }}</option>@endforeach</select></div>
<div class="col-md-6"><label>Lokasi Proyek</label><input name="project_location" value="{{ old('project_location') }}" class="form-control" required></div>
<div class="col-md-6"><label>Unit (tersedia)</label><select name="equipment_id" class="form-select">@foreach($units as $u)<option value="{{ $u->id }}">{{ $u->typeLabel() }} - {{ $u->name }} (Rp {{ number_format($u->daily_rate,0,',','.') }}/hari, min {{ $u->minimumDays() }} hari)</option>@endforeach</select></div>
<div class="col-md-6"><label>Operator (tersedia)</label><select name="operator_id" class="form-select">@foreach($operators as $o)<option value="{{ $o->id }}">{{ $o->name }} - {{ $o->license_no }}</option>@endforeach</select></div>
<div class="col-md-6"><label>Tanggal Mulai</label><input type="date" name="start_date" value="{{ old('start_date',date('Y-m-d')) }}" class="form-control" required></div>
<div class="col-md-6"><label>Durasi (hari)</label><input type="number" name="days" min="1" max="90" value="{{ old('days',3) }}" class="form-control" required></div>
<div class="col-12"><label>Inspeksi Kondisi Saat Keluar</label><textarea name="catatan" class="form-control" placeholder="Contoh: hidrolik normal, BBM penuh">{{ old('catatan') }}</textarea></div>
<div class="col-12"><button class="btn btn-warning">Simpan</button></div></form>
@endsection
