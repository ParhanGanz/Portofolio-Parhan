<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Informasi;
use App\Models\Kemampuan;

class HomeController extends Controller
{
   public function index()
{
    $informasi = Informasi::first();
    $kemampuans = Kemampuan::all();

    return view('welcome', compact('informasi', 'kemampuans'));
}

}
