<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        return view('dashboard');
    }

    public function informasi() {
        return view('dashboard.informasi');
    }

    public function kemampuan() {
        return view('dashboard.kemampuan');
    }

    public function projek() {
        return view('dashboard.projek');
    }
}