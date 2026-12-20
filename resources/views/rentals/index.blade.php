@extends('layout')
@section('content')
<div class="d-flex justify-content-between mb-2"><h4>Penyewaan</h4><a href="{{ route('rentals.create') }}" class="btn btn-warning">+ Sewa Baru</a></div>
<form class="row g-2 mb-3" method="get"><div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama pelanggan"></div>
<div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option><option @selected(request('status')=='berjalan')>berjalan</option><option @selected(request('status')=='selesai')>selesai</option></select></div>
<div class="col-auto"><button class="btn btn-dark">Filter</button></div></form>
<div class="table-responsive"><table class="table table-bordered bg-white"><tr><th>#</th><th>Pelanggan</th><th>Unit</th><th>Operator</th><th>Periode</th><th>Status</th><th>Total</th><th></th></tr>
@foreach($rentals as $r)<tr><td>{{ $r->id }}</td><td>{{ $r->customer->name }}</td><td>{{ $r->equipment?->name }}</td><td>{{ $r->operator->name }}</td>
<td>{{ $r->start_date->format('d/m/y') }} - {{ $r->due_date->format('d/m/y') }}</td>
<td>{{ $r->status }} @if($r->isLate())<span class="badge bg-danger">terlambat</span>@endif</td><td>{{ $r->total ? 'Rp '.number_format($r->total,0,',','.') : '-' }}</td>
<td class="text-nowrap"><a href="{{ route('rentals.show',$r) }}" class="btn btn-sm btn-outline-dark">Detail</a>
@if(auth()->user()->isAdmin() && $r->status=='selesai')<form method="post" action="{{ route('rentals.destroy',$r) }}" class="d-inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>@endif</td></tr>@endforeach</table></div>
@endsection
