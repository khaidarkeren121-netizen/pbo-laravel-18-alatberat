@extends('layout')
@section('content')
<h4>{{ $title }}</h4>
<form class="row g-2 mb-3" method="get"><div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari..."></div>
@foreach($filters as $f => $opts)<div class="col-md-2"><select name="{{ $f }}" class="form-select"><option value="">Semua {{ $f }}</option>
@foreach($opts as $o)<option value="{{ $o }}" @selected(request($f)==$o)>{{ $o }}</option>@endforeach</select></div>@endforeach
<div class="col-auto"><button class="btn btn-dark">Filter</button></div></form>
<div class="table-responsive"><table class="table table-bordered bg-white"><tr>@foreach($columns as $l=>$c)<th>{{ $l }}</th>@endforeach<th></th></tr>
@foreach($rows as $r)<tr>@foreach($columns as $c)<td>{{ $c($r) }}</td>@endforeach
<td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?edit={{ $r->id }}">Edit</a>
<form method="post" action="{{ route($prefix.'.destroy',$r->id) }}" class="d-inline" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach</table></div>
<div class="card card-body"><h6>{{ $edit ? 'Edit data' : 'Tambah data' }}</h6>
<form method="post" class="row g-2" action="{{ $edit ? route($prefix.'.update',$edit->id) : route($prefix.'.store') }}">@csrf @if($edit)@method('PUT')@endif
@foreach($fields as $n => $f)<div class="col-md-3"><label class="small">{{ $f[0] }}</label>
@if($f[1]=='select')<select name="{{ $n }}" class="form-select">@foreach($f[2] as $o)<option @selected(old($n,data_get($edit,$n))==$o)>{{ $o }}</option>@endforeach</select>
@else<input name="{{ $n }}" type="{{ $f[1] }}" step="any" value="{{ old($n,data_get($edit,$n)) }}" class="form-control">@endif</div>@endforeach
<div class="col-12"><button class="btn btn-warning">Simpan</button>@if($edit)<a href="?" class="btn btn-link">Batal</a>@endif</div></form></div>
@endsection
