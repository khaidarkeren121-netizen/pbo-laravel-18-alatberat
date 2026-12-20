<?php
namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __invoke(Request $r, ReportService $s)
    {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date|after_or_equal:from']);
        $from = $r->from ?: now()->startOfMonth()->toDateString();
        $to = $r->to ?: now()->toDateString();
        return view('report', ['from' => $from, 'to' => $to, 'summary' => $s->summary($from, $to), 'details' => $s->details($from, $to)]);
    }
}
