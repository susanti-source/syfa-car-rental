@extends('dashboards.layout')

@section('title', 'Dashboard Owner')

@section('content')
    <section class="dashboard-welcome">
        <span class="dashboard-kicker">OWNER</span>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p>Dashboard pemantauan dan laporan SYFA CAR RENTAL untuk akun Owner.</p>
    </section>
@endsection
