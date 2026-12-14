<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::all();

        if ($request->expectsJson()) {
            return response()->json(['data' => $kategoris]);
        }

        return view('kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kategori berhasil ditambahkan.',
                'data' => $kategori,
            ], 201);
        }

        return redirect('/kategori');
    }

    public function edit(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json(['data' => $kategori]);
        }

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required',
        ]);

        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Kategori berhasil diperbarui.',
                'data' => $kategori->fresh(),
            ]);
        }

        return redirect('/kategori');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Kategori berhasil dihapus.']);
        }

        return redirect('/kategori');
    }
}
