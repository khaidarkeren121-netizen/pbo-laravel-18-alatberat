<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sewa Alat Berat</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>.navbar{background:#b45309}@media print{.no-print{display:none}}</style></head>
<body class="bg-light">
@auth
<nav class="navbar navbar-expand-lg navbar-dark mb-4 no-print"><div class="container">
<a class="navbar-brand" href="{{ route('dashboard') }}">🏗️ Sewa Alat Berat</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#m"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="m"><div class="navbar-nav me-auto">
<a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a><a class="nav-link" href="{{ route('rentals.index') }}">Penyewaan</a>
@if(auth()->user()->isAdmin())<a class="nav-link" href="{{ route('equipment.index') }}">Unit</a><a class="nav-link" href="{{ route('operators.index') }}">Operator</a>
<a class="nav-link" href="{{ route('customers.index') }}">Pelanggan</a><a class="nav-link" href="{{ route('report') }}">Laporan</a>@endif</div>
<form method="post" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">@csrf
<span class="text-white small">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span><button class="btn btn-sm btn-light">Logout</button></form></div></div></nav>
@endauth
<div class="container pb-5">
@if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@yield('content')</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
