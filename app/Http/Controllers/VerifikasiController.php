<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\OtpEmail;
use App\Models\Verification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class VerifikasiController extends Controller
{
    public function index()
    {
        return view('verifikasi');
    }

    public function show($unique_id)
    {
        $verify = Verification::whereUserId(Auth::user()->id)
            ->whereUniqueId($unique_id)
            ->whereStatus('aktif')
            ->count();
        if (!$verify) abort(404);
        return view('verification.show', compact('unique_id'));
    }

    public function update(Request $request, $unique_id)
    {
        $verify = Verification::whereUserId(Auth::user()->id)
            ->whereUniqueId($unique_id)
            ->whereStatus('aktif')
            ->first();

        if (!$verify) abort(404);
        if (!$verify || md5($request->otp) != $verify->otp) {
            if ($verify) {
                $verify->update(['status' => 'invalid']);
            }
            return redirect('/verify')->with('failed', 'Kode OTP salah.');
        }

        $verify->update(['status' => 'valid']);
        User::find($verify->user_id)->update(['status' => 'aktif']);
        return redirect('/pengguna')->with('success', 'Verifikasi berhasil.');
    }

    public function store(Request $request)
    {
        if ($request->type == 'register') {
            $user = Auth::user();
        } else {
            // tambahkan logika reset_password jika perlu
            return back()->with('failed', 'Tipe verifikasi tidak dikenali.');
        }

        if (!$user) return back()->with('failed', 'User tidak ditemukan.');

        $otp = rand(100000, 999999);
        $verify = Verification::create([
            'user_id' => $user->id,
            'unique_id' => uniqid(),
            'otp' => md5($otp),
            'type' => $request->type,
            'send_via' => 'email',
            'status' => 'aktif'
        ]);

        Mail::to($user->email)->send(new OtpEmail($otp));

        return redirect('/verify/' . $verify->unique_id);
    }

    public function formLupaPassword()
    {
        return view('lupaPassword.lupa_pass');
    }

    public function kirimOtpReset(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();

        if (!$user) return back()->with('failed', 'Email tidak ditemukan.');

        $otp = rand(100000, 999999);
        $verify = Verification::create([
            'user_id' => $user->id,
            'unique_id' => uniqid(),
            'otp' => md5($otp),
            'type' => 'reset_password',
            'send_via' => 'email',
            'status' => 'aktif'
        ]);

       Mail::to($user->email)->send(new OtpEmail($otp));

        return redirect('/reset-password/' . $verify->unique_id)->with('success', 'Kode OTP dikirim ke email.');
    }

    public function formResetPassword($unique_id)
    {
        $verify = Verification::where('unique_id', $unique_id)
            ->where('type', 'reset_password')
            ->where('status', 'aktif')
            ->first();

        if (!$verify) abort(404);

        return view('lupaPassword.reset_pass', compact('unique_id'));
    }

    public function resetPassword(Request $request, $unique_id)
    {
        $request->validate([
            'otp' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        $verify = Verification::where('unique_id', $unique_id)
            ->where('type', 'reset_password')
            ->where('status', 'aktif')
            ->first();

        if (!$verify || md5($request->otp) !== $verify->otp) {
            return back()->with('failed', 'OTP salah atau tidak valid.');
        }

        $verify->update(['status' => 'valid']);
        $user = User::find($verify->user_id);
        $user->update(['password' => Hash::make($request->password)]);

        return redirect('/login')->with('success', 'Password berhasil direset.');
    }
}
