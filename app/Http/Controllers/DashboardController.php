<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboards.admin');
    }

    public function pelanggan(): View
    {
        return view('dashboards.pelanggan');
    }

    public function owner(): View
    {
        return view('dashboards.owner');
    }
}
