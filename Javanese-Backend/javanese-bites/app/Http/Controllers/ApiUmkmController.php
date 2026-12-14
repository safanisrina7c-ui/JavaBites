<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiUmkmController extends Controller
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

        $umkms = Umkm::query()
            ->leftJoin(
                'kota_kabupaten as d',
                'umkm.id_daerah',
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
                'umkm.*',
                'd.nama_daerah as nama_daerah',
                'd.id_provinsi as id_provinsi',
                'p.nama_provinsi as nama_provinsi',
            ])
            ->when($filters['q'] ?? null, function ($query, string $term) {
                $query->where(function ($query) use ($term) {
                    $query->where('umkm.nama_umkm', 'like', "%{$term}%")
                        ->orWhere('umkm.alamat_lengkap', 'like', "%{$term}%");
                });
            })
            ->when(
                $filters['daerah_id'] ?? null,
                fn ($query, int $id) => $query->where('umkm.id_daerah', $id)
            )
            ->when(
                $filters['provinsi_id'] ?? null,
                fn ($query, int $id) => $query->where('d.id_provinsi', $id)
            )
            ->orderBy('umkm.nama_umkm')
            ->get()
            ->map(fn (Umkm $umkm) => [
                'id' => $umkm->id_umkm,
                'name' => $umkm->nama_umkm,
                'address' => $umkm->alamat_lengkap,
                'district' => $umkm->kecamatan,
                'village' => $umkm->kelurahan,
                'postal_code' => $umkm->kode_pos,
                'phone' => $umkm->no_telepon,
                'google_maps_url' => $umkm->link_google_maps,
                'latitude' => $umkm->latitude,
                'longitude' => $umkm->longitude,
                'region' => $umkm->nama_daerah,
                'province' => $umkm->nama_provinsi,
                'province_id' => $umkm->id_provinsi,
                'has_coordinates' => $umkm->latitude !== null
                    && $umkm->longitude !== null,
            ]);

        return response()->json([
            'success' => true,
            'data' => $umkms,
        ]);
    }
}
