@extends('layouts.app')

@section('content')
<div class="container text-center" style="margin-top: 100px;">
    <h1 class="fw-bold">Selamat Datang</h1>
    <p class="text-muted">Silakan masuk atau mendaftar untuk melihat katalog dan mulai menonton.</p>

    <div class="mt-4">
        <a href="{{ route('login') }}" class="btn btn-primary px-4 me-2">Log In</a>
        <a href="{{ route('register') }}" class="btn btn-outline-primary px-4">Register</a>
    </div>
</div>
@endsection