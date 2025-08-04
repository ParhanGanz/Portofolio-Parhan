<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasi;

class HomeController extends Controller
{
    public function index()
    {
        $informasi = Informasi::latest()->first(); // ambil data terbaru
        return view('welcome', compact('informasi'));
    }
}
