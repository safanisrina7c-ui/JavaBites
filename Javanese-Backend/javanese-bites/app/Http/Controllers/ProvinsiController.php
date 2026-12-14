<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use Illuminate\Http\Request;

class ProvinsiController extends Controller
{
    public function index(Request $request)
    {
        $provinsis = Provinsi::all();

        if ($request->expectsJson()) {
            return response()->json(['data' => $provinsis]);
        }

        return view('provinsi.index', compact('provinsis'));
    }

    public function create()
    {
        return view('provinsi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_provinsi' => 'required',
        ]);

        $provinsi = Provinsi::create([
            'nama_provinsi' => $request->nama_provinsi,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Provinsi berhasil ditambahkan.',
                'data' => $provinsi,
            ], 201);
        }

        return redirect('/provinsi');
    }

    public function edit(Request $request, $id)
    {
        $provinsi = Provinsi::findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json(['data' => $provinsi]);
        }

        return view('provinsi.edit', compact('provinsi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_provinsi' => 'required',
        ]);

        $provinsi = Provinsi::findOrFail($id);

        $provinsi->update([
            'nama_provinsi' => $request->nama_provinsi,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Provinsi berhasil diperbarui.',
                'data' => $provinsi->fresh(),
            ]);
        }

        return redirect('/provinsi');
    }

    public function destroy($id)
    {
        $provinsi = Provinsi::findOrFail($id);
        $provinsi->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Provinsi berhasil dihapus.']);
        }

        return redirect('/provinsi');
    }
}
