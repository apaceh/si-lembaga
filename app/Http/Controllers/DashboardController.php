<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;

class DashboardController extends Controller
{
  public function index()
  {
    $rekapProvinsi = Lembaga::rekapLembagaByProvinsi();
    $rekapKabupaten = Lembaga::rekapLembagaByKabupaten();
    return view('contents.dashboard.index', compact('rekapProvinsi', 'rekapKabupaten'));
  }
}
