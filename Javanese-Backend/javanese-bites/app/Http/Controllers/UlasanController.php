<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index(Request $request)
    {
        $ulasans = Ulasan::with('kuliner')
            ->orderByDesc('tanggal_ulasan')
            ->get();

        if ($request->expectsJson()) {
            return response()->json(['data' => $ulasans]);
        }

        return view('ulasan.index', compact('ulasans'));
    }

    public function create()
    {
        $kuliners = Kuliner::all();

        return view('ulasan.create', compact('kuliners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kuliner' => 'required',
            'nama_pengguna' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required',
        ]);

        $ulasan = Ulasan::create([
            'id_kuliner' => $request->id_kuliner,
            'nama_pengguna' => $request->nama_pengguna,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ulasan berhasil ditambahkan.',
                'data' => $ulasan,
            ], 201);
        }

        return redirect('/ulasan')->with('success', 'Ulasan berhasil ditambahkan.');
    }

    public function edit(Request $request, $id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $kuliners = Kuliner::all();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $ulasan,
                'kuliners' => $kuliners,
            ]);
        }

        return view('ulasan.edit', compact('ulasan', 'kuliners'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kuliner' => 'required',
            'nama_pengguna' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required',
        ]);

        $ulasan = Ulasan::findOrFail($id);

        $ulasan->update([
            'id_kuliner' => $request->id_kuliner,
            'nama_pengguna' => $request->nama_pengguna,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ulasan berhasil diperbarui.',
                'data' => $ulasan->fresh(),
            ]);
        }

        return redirect('/ulasan')->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Ulasan berhasil dihapus.']);
        }

        return redirect('/ulasan')->with('success', 'Ulasan berhasil dihapus.');
    }
}
