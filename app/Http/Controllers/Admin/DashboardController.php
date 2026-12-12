<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceBooking;


class DashboardController extends Controller
{
    public function index() {
        $stats = ServiceBooking::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total','status' );

        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'stats' => $stats,
        ]);
    }
}
