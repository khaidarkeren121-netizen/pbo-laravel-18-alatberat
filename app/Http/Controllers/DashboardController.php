<?php
namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function __invoke(DashboardService $s) { return view('dashboard', ['s' => $s->stats()]); }
}
