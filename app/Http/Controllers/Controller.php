<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HubungiController extends Controller
{
    public function kirim(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string',
            'g-recaptcha-response' => 'required',
        ]);

        // Verifikasi token reCAPTCHA ke Google
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
        ]);

        $data = $response->json();

        if (!$data['success']) {
            return back()->withErrors(['captcha' => 'Verifikasi captcha gagal, coba lagi.'])->withInput();
        }

        // Misalnya kirim email (bisa disesuaikan)
        // Mail::to('admin@inaklug.com')->send(new PesanBaruMail($request->all()));

        return back()->with('success', 'Pesan kamu berhasil dikirim!');
    }
}
