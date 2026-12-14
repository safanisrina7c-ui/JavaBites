<?php

namespace App\Http\Controllers;

use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ApiFavoritController extends Controller
{
    // Menampilkan daftar favorit pengguna
    public function index(Request $request): JsonResponse
    {
        $favorit = Favorit::where('user_id', $request->user()->id)
            ->with('kuliner')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'total' => $favorit->count(),
            'data' => $favorit,
        ]);
    }

    // Menambahkan kuliner ke favorit
    public function store(Request $request, int $idKuliner): JsonResponse
    {
        $validator = Validator::make([
            'id_kuliner' => $idKuliner,
        ], [
            'id_kuliner' => 'required|exists:kuliner,id_kuliner',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Kuliner tidak ditemukan.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $favorit = Favorit::firstOrCreate([
            'user_id' => $request->user()->id,
            'id_kuliner' => $idKuliner,
        ]);

        return response()->json([
            'success' => true,
            'message' => $favorit->wasRecentlyCreated
                ? 'Kuliner berhasil ditambahkan ke favorit.'
                : 'Kuliner sudah ada di daftar favorit.',
            'is_favorited' => true,
            'data' => $favorit,
        ], $favorit->wasRecentlyCreated ? 201 : 200);
    }

    // Menghapus kuliner dari favorit
    public function destroy(Request $request, int $idKuliner): JsonResponse
    {
        $deleted = Favorit::where('user_id', $request->user()->id)
            ->where('id_kuliner', $idKuliner)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => $deleted
                ? 'Kuliner berhasil dihapus dari favorit.'
                : 'Kuliner tidak ditemukan di daftar favorit.',
            'is_favorited' => false,
        ]);
    }
}
