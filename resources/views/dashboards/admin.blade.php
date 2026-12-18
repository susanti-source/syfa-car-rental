@extends('dashboards.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="dashboard-welcome">
        <span class="dashboard-kicker">ADMIN</span>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p>Dashboard operasional SYFA CAR RENTAL untuk akun role Admin.</p>
    </section>
@endsection
