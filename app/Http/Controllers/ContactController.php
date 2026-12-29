<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\HubungiCmsController;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public const LAYANAN = [
        'Radiologi',
        'MCU',
        'Hemodialisa',
        'Laboratorium',
        'Vaksinasi',
        'Farmasi',
        'Konsultasi Dokter Umum & Spesialis',
        'Elektromedis',
        'Kerja Sama & Kemitraan',
        'Lainnya',
    ];

    public function index()
    {
        return view('hubungi', [
            'layananOptions' => self::LAYANAN,
            'sent' => session('sent', false),
            'hubungiHero' => HubungiCmsController::publicHero(),
            'hubungiContact' => HubungiCmsController::publicContact(),
            'hubungiQuestion' => HubungiCmsController::publicQuestion(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'telepon' => ['required', 'string', 'max:40', 'regex:/^[0-9+\-\s().]+$/'],
            'perusahaan' => ['nullable', 'string', 'max:150'],
            'layanan' => ['required', 'string', Rule::in(self::LAYANAN)],
            'pesan' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 120 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 190 karakter.',
            'telepon.required' => 'Nomor telepon/HP wajib diisi.',
            'telepon.max' => 'Nomor telepon maksimal 40 karakter.',
            'telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
            'perusahaan.max' => 'Nama perusahaan maksimal 150 karakter.',
            'layanan.required' => 'Silakan pilih layanan.',
            'layanan.in' => 'Layanan yang dipilih tidak tersedia.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan terlalu pendek (minimal 5 karakter).',
            'pesan.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $data['perusahaan'] = $data['perusahaan'] ?? null;

        ContactMessage::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Pertanyaan Berhasil Dikirim!',
            ], 201);
        }

        return redirect()->route('hubungi')->with('sent', true);
    }
}
