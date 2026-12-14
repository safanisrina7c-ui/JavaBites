<?php

namespace App\Http\Controllers;

use App\Models\Restoran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiRestoranController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'daerah_id' => [
                'nullable',
                'integer',
                'exists:kota_kabupaten,id_daerah'
            ],
            'provinsi_id' => [
                'nullable',
                'integer',
                'exists:provinsi,id_provinsi'
            ],
        ]);

        $restorans = Restoran::query()
            ->leftJoin(
                'kota_kabupaten as d',
                'restoran.id_daerah',
                '=',
                'd.id_daerah'
            )
            ->leftJoin(
                'provinsi as p',
                'd.id_provinsi',
                '=',
                'p.id_provinsi'
            )
            ->select([
                'restoran.*',
                'd.nama_daerah as nama_daerah',
                'd.id_provinsi as id_provinsi',
                'p.nama_provinsi as nama_provinsi',
            ])
            ->when($filters['q'] ?? null, function ($query, string $term) {
                $query->where(function ($query) use ($term) {
                    $query->where('restoran.nama_restoran', 'like', "%{$term}%")
                        ->orWhere('restoran.alamat_lengkap', 'like', "%{$term}%");
                });
            })
            ->when(
                $filters['daerah_id'] ?? null,
                fn ($query, int $id) => $query->where('restoran.id_daerah', $id)
            )
            ->when(
                $filters['provinsi_id'] ?? null,
                fn ($query, int $id) => $query->where('d.id_provinsi', $id)
            )
            ->orderBy('restoran.nama_restoran')
            ->get()
            ->map(fn (Restoran $restoran) => [
                'id' => $restoran->id_restoran,
                'name' => $restoran->nama_restoran,
                'address' => $restoran->alamat_lengkap,
                'district' => $restoran->kecamatan,
                'village' => $restoran->kelurahan,
                'postal_code' => $restoran->kode_pos,
                'phone' => $restoran->no_telepon,
                'google_maps_url' => $restoran->link_google_maps,
                'latitude' => $restoran->latitude,
                'longitude' => $restoran->longitude,
                'region' => $restoran->nama_daerah,
                'province' => $restoran->nama_provinsi,
                'province_id' => $restoran->id_provinsi,
                'has_coordinates' => $restoran->latitude !== null
                    && $restoran->longitude !== null,
            ]);

        return response()->json([
            'success' => true,
            'data' => $restorans,
        ]);
    }
}
