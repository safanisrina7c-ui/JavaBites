<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use Illuminate\Http\Request;

class KulinerController extends Controller
{
    // Menampilkan semua data kuliner
    public function index(Request $request)
    {
        $kuliners = Kuliner::with(['kategori', 'daerah'])
            ->orderBy('nama_kuliner')
            ->get();

        if ($request->expectsJson()) {
            return response()->json(['data' => $kuliners]);
        }

        return view('kuliner.index', compact('kuliners'));
    }

    // Menyimpan data kuliner baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_kuliner' => 'required',
            'id_kategori' => 'required|integer',
            'id_daerah' => 'required|integer',
        ]);

        $kuliner = Kuliner::create([
            'nama_kuliner' => $request->nama_kuliner,
            'id_kategori' => $request->id_kategori,
            'id_daerah' => $request->id_daerah,
            'deskripsi' => $request->deskripsi,
            'sejarah' => $request->sejarah,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kuliner berhasil ditambahkan.',
                'data' => $kuliner->load(['kategori', 'daerah']),
            ], 201);
        }

        return redirect('/kuliner');
    }

    // Menampilkan halaman edit
    public function edit(Request $request, $id)
    {
        $kuliner = Kuliner::findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json(['data' => $kuliner]);
        }

        return view('kuliner.edit', compact('kuliner'));
    }

    // Memperbarui data kuliner
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kuliner' => 'required',
            'id_kategori' => 'required|integer',
            'id_daerah' => 'required|integer',
        ]);

        $kuliner = Kuliner::findOrFail($id);

        $kuliner->update([
            'nama_kuliner' => $request->nama_kuliner,
            'id_kategori' => $request->id_kategori,
            'id_daerah' => $request->id_daerah,
            'deskripsi' => $request->deskripsi,
            'sejarah' => $request->sejarah,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kuliner berhasil diperbarui.',
                'data' => $kuliner->fresh(['kategori', 'daerah']),
            ]);
        }

        return redirect('/kuliner');
    }

    // Menghapus data kuliner
    public function destroy($id)
    {
        $kuliner = Kuliner::findOrFail($id);

        $kuliner->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Kuliner berhasil dihapus.']);
        }

        return redirect('/kuliner');
    }
}
