<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use Illuminate\Http\Request;
use App\Models\ServiceBooking;
use Illuminate\Support\Str;

class ServiceBookingController extends Controller
{
    public function create()
    {
        return view('service', ['title' =>'Booking Service']);
    }

    public function store(StoreBookingRequest $request)
    {
        $booking = ServiceBooking::create([
            ...$request->validated(),
            'code' => 'SVC-' . now()->format('ymd') . '-' . strtoupper(Str::random(4)),
            'status' => 'baru',
        ]);
        return redirect()->route('service.success', $booking);
    }

    public function success(ServiceBooking $booking)
    {
        return view('service-success', [
            'title' => 'Booking Berhasil',
            'booking' => $booking,
        ]);
    }
}
