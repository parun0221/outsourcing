<?php

namespace App\Http\Controllers;

use App\Models\Otp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreOtpRequest;
use App\Http\Requests\UpdateOtpRequest;
use App\Models\User;
use Carbon\Carbon;

class OtpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOtpRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Otp $otp)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Otp $otp)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOtpRequest $request, Otp $otp)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Otp $otp)
    {
        //
    }

    public function sendOtp(Request $request)
    {
        
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otpCode = rand(100000, 999999);
        $expiresAt = now()->addMinutes(10);

        
        Otp::updateOrCreate(
            ['email' => $request->email],
            ['otp' => $otpCode, 'is_used' => false, 'expires_at' => $expiresAt]
        );

        
        Mail::raw("Kode OTP Anda: $otpCode", function ($message) use ($request) {
            $message->to($request->email)->subject('Kode OTP Verifikasi Email');
        });

        return response()->json(['message' => 'OTP telah dikirim ke email Anda.']);
    }

    
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:6'
        ]);

        $otp = Otp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['message' => 'OTP tidak valid atau telah kedaluwarsa.'], 400);
        }

        $otp->update(['is_used' => true]);

        return response()->json(['message' => 'OTP valid.']);
    }
}
