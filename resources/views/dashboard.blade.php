@extends('layout')
@section('content')
<h4>Dashboard</h4>
<div class="row g-3 mb-4">
@foreach([['Total Unit',$s['total'],'dark'],['Tersedia',$s['tersedia'],'success'],['Disewa',$s['disewa'],'primary'],['Perawatan',$s['perawatan'],'danger'],['Sewa Aktif',$s['aktif'],'info'],['Terlambat',$s['terlambat'],'warning']] as [$l,$v,$c])
<div class="col-6 col-md-2"><div class="card text-bg-{{ $c }}"><div class="card-body"><div class="small">{{ $l }}</div><div class="fs-3">{{ $v }}</div></div></div></div>@endforeach
</div>
@if(auth()->user()->isAdmin())<div class="alert alert-secondary">Pendapatan bulan ini: <b>Rp {{ number_format($s['pendapatan'],0,',','.') }}</b></div>@endif
<div class="row g-3"><div class="col-md-6"><div class="card card-body"><h6>⚠️ Unit perlu perhatian (health score &lt; 70%)</h6>
@forelse($s['perhatian'] as $u)<div>{{ $u->code }} - {{ $u->name }}: <b>{{ $u->healthScore() }}%</b></div>@empty<small class="text-muted">Semua unit sehat.</small>@endforelse</div></div>
<div class="col-md-6"><div class="card card-body"><h6>Penyewaan terbaru</h6>
@foreach($s['terbaru'] as $r)<div><a href="{{ route('rentals.show',$r) }}">#{{ $r->id }}</a> {{ $r->customer->name }} - {{ $r->status }}</div>@endforeach</div></div></div>
@endsection
