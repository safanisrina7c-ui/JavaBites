<?php

namespace App\Http\Controllers;

use App\Models\BalasanPesanBantuan;
use App\Models\PesanBantuan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportMessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'kategori' => ['required', 'in:akun,kuliner,kelas,saran,kendala'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan' => ['required', 'string', 'max:3000'],
        ]);

        $message = PesanBantuan::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'status' => 'baru',
        ]);

        return response()->json([
            'message' => 'Pesan bantuan berhasil dikirim.',
            'data' => $message->load('balasan'),
        ], 201);
    }

    public function index(): JsonResponse
    {
        $messages = PesanBantuan::query()
            ->with(['user:id,name,email', 'balasan.admin:id,name'])
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $messages]);
    }

    public function reply(Request $request, PesanBantuan $pesanBantuan): JsonResponse
    {
        $validated = $request->validate([
            'pesan' => ['required', 'string', 'max:3000'],
        ]);

        $reply = BalasanPesanBantuan::create([
            'pesan_bantuan_id' => $pesanBantuan->id,
            'admin_id' => $request->user()->id,
            'pesan' => $validated['pesan'],
        ]);

        $pesanBantuan->update(['status' => 'dibalas']);

        return response()->json([
            'message' => 'Balasan admin berhasil dikirim.',
            'data' => $reply->load('admin:id,name'),
        ], 201);
    }
}
