<?php

namespace App\Http\Controllers;

use App\Models\Daerah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DaerahController extends Controller
{
    public function index(Request $request)
    {
        $daerahs = DB::table('kota_kabupaten')
            ->join('provinsi', 'kota_kabupaten.id_provinsi', '=', 'provinsi.id_provinsi')
            ->select('kota_kabupaten.*', 'provinsi.nama_provinsi')
            ->get();

        $provinsis = DB::table('provinsi')->get();

        if ($request->expectsJson()) {
            $daerahs->transform(function ($daerah) {
                $daerah->foto_url = $daerah->foto_daerah
                    ? url(Storage::disk('public')->url($daerah->foto_daerah))
                    : null;

                return $daerah;
            });

            return response()->json([
                'data' => $daerahs,
                'provinsis' => $provinsis,
            ]);
        }

        return view('daerah.index', compact('daerahs', 'provinsis'));
    }

    public function create()
    {
        $provinsis = DB::table('provinsi')->get();

        return view('daerah.create', compact('provinsis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_provinsi' => 'required|exists:provinsi,id_provinsi',
            'nama_daerah' => 'required|string|max:255',
            'jenis_daerah' => 'required|in:Kota,Kabupaten',
            'foto_daerah' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto_daerah')) {
            $data['foto_daerah'] = $request->file('foto_daerah')
                ->store('gambar daerah', 'public');
        }

        Daerah::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Daerah berhasil ditambahkan.',
            ], 201);
        }

        return redirect('/daerah');
    }

    public function edit(Request $request, $id)
    {
        $daerah = Daerah::findOrFail($id);
        $provinsis = DB::table('provinsi')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $daerah,
                'provinsis' => $provinsis,
            ]);
        }

        return view('daerah.edit', compact('daerah', 'provinsis'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'id_provinsi' => 'required|exists:provinsi,id_provinsi',
            'nama_daerah' => 'required|string|max:255',
            'jenis_daerah' => 'required|in:Kota,Kabupaten',
            'foto_daerah' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $daerah = Daerah::findOrFail($id);

        if ($request->hasFile('foto_daerah')) {
            $data['foto_daerah'] = $request->file('foto_daerah')
                ->store('gambar daerah', 'public');
        }

        $daerah->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Daerah berhasil diperbarui.',
                'data' => $daerah->fresh(),
            ]);
        }

        return redirect('/daerah');
    }

    public function destroy($id)
    {
        $daerah = Daerah::findOrFail($id);

        $daerah->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Daerah berhasil dihapus.']);
        }

        return redirect('/daerah');
    }
}
