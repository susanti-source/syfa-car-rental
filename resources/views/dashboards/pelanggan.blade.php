@extends('dashboards.layout')

@section('title', 'Dashboard Pelanggan')

@section('content')
    <section class="dashboard-welcome">
        <span class="dashboard-kicker">PELANGGAN</span>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p>Dashboard akun Pelanggan untuk melihat dan mengelola penyewaan SYFA.</p>
    </section>
@endsection
