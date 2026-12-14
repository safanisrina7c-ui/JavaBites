<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class ApiUlasanController extends Controller
{
    /**
     * Menampilkan semua ulasan dari satu kuliner.
     */
    public function index($id)
    {
        $kuliner = Kuliner::findOrFail($id);

        $ulasans = $kuliner->ulasan()
            ->orderByDesc('tanggal_ulasan')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $ulasans,
        ]);
    }

    /**
     * Menyimpan ulasan baru tanpa harus login.
     */
    public function store(Request $request, $id)
    {
        $kuliner = Kuliner::findOrFail($id);

        $validated = $request->validate([
            'nama_pengguna' => 'required|string|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:2000',
        ]);

        $ulasan = $kuliner->ulasan()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dikirim.',
            'data' => $ulasan,
        ], 201);
    }
}
