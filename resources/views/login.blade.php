@extends('layout')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-4"><div class="card card-body shadow-sm">
<h4 class="mb-3">🏗️ Login</h4>
<form method="post" action="{{ route('login') }}">@csrf
<input name="email" type="email" value="{{ old('email') }}" class="form-control mb-2" placeholder="Email" required>
<input name="password" type="password" class="form-control mb-2" placeholder="Password" required>
<div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="r"><label for="r" class="form-check-label">Ingat saya</label></div>
<button class="btn btn-warning w-100">Masuk</button></form>
<small class="text-muted mt-3">Demo: admin@example.com / user@example.com, password: <b>password</b></small></div></div></div>
@endsection
