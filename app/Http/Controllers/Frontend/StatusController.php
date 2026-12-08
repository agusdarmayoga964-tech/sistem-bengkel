<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceBooking;

class StatusController extends Controller
{
    public function index()
    {
        return view('status', ['title' => 'Cek Status']);
    }

    public function check(Request $request)
    {
        $validated = $request->validate([
            'code' =>['required', 'string'],
            'phone' =>['required', 'string'],
        ]);

        $booking = ServiceBooking::where('code', strtoupper((trim($validated['code']))))
        ->where('phone', trim($validated['phone']))
        ->first();

        if (! $booking) {
            return back()
                ->withInput()
                ->withErrors(['code' => 'Kode booking atau nomor HP tidak cocok.']);

        }
        return view('status', [
            'title'   => 'Cek Status',
            'booking' => $booking,
        ]);

    }
}
