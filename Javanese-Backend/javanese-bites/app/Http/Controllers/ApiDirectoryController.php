<?php

namespace App\Http\Controllers;

use App\Models\Daerah;
use App\Models\Provinsi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiDirectoryController extends Controller
{
    public function provinces(): JsonResponse
    {
        $provinces = Provinsi::query()
            ->with(['daerah' => fn ($query) => $query->orderBy('nama_daerah')])
            ->orderBy('nama_provinsi')
            ->get()
            ->map(fn (Provinsi $province): array => [
                'id' => $province->id_provinsi,
                'name' => $province->nama_provinsi,
                'regions' => $province->daerah->map(fn (Daerah $region): array => [
                    'id' => $region->id_daerah,
                    'name' => $region->nama_daerah,
                    'type' => $region->jenis_daerah,
                ])->values(),
            ]);

        return response()->json(['data' => $provinces]);
    }

    public function regions(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'provinsi_id' => ['nullable', 'integer', 'exists:provinsi,id_provinsi'],
        ]);

        $regions = Daerah::query()
            ->with('provinsi')
            ->with(['kuliners:id_kuliner,id_daerah,nama_kuliner'])
            ->withCount('kuliners')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('nama_daerah', 'like', "%{$term}%")
                        ->orWhereHas('provinsi', function ($query) use ($term): void {
                            $query->where('nama_provinsi', 'like', "%{$term}%");
                        });
                });
            })
            ->when($filters['provinsi_id'] ?? null, fn ($query, int $provinceId) => $query->where('id_provinsi', $provinceId))
            ->orderBy('nama_daerah')
            ->get()
           ->map(fn (Daerah $region): array => [
                'id' => $region->id_daerah,
                'name' => $region->nama_daerah,
                'type' => $region->jenis_daerah,
                'foto_daerah' => $region->foto_daerah,
                'province_id' => $region->id_provinsi,
                'province' => $region->provinsi?->nama_provinsi,
                'culinary_count' => $region->kuliners_count,
                'kuliners' => $region->kuliners->map(fn ($kuliner): array => [
                    'id' => $kuliner->id_kuliner,
                    'name' => $kuliner->nama_kuliner,
                ])->values(),
            ]);

        return response()->json(['data' => $regions]);
    }
}
