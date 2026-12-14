<?php

namespace App\Http\Controllers;

use App\Http\Resources\KulinerResource;
use App\Models\Kuliner;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ApiKulinerController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'daerah' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $kuliners = Kuliner::query()
            ->with($this->relations())
            ->withCount('ulasan')
            ->withAvg('ulasan', 'rating')
            ->when($filters['q'] ?? null, function ($query, string $term): void {
                $query->where(function ($query) use ($term): void {
                    $query->where('nama_kuliner', 'like', "%{$term}%")
                        ->orWhere('deskripsi', 'like', "%{$term}%")
                        ->orWhere('sejarah', 'like', "%{$term}%")
                        ->orWhereHas('daerah', function ($query) use ($term): void {
                            $query->where('nama_daerah', 'like', "%{$term}%")
                                ->orWhereHas('provinsi', function ($query) use ($term): void {
                                    $query->where('nama_provinsi', 'like', "%{$term}%");
                                });
                        });
                });
            })
            ->when($filters['daerah'] ?? null, function ($query, string $daerah): void {
                $query->whereHas('daerah', function ($query) use ($daerah): void {
                    $query->where('nama_daerah', 'like', "%{$daerah}%")
                        ->orWhereHas('provinsi', function ($query) use ($daerah): void {
                            $query->where('nama_provinsi', 'like', "%{$daerah}%");
                        });
                });
            })
            ->orderBy('nama_kuliner')
            ->paginate($filters['per_page'] ?? 20);

        return KulinerResource::collection($kuliners);
    }

    public function show(Kuliner $kuliner): KulinerResource
    {
        return new KulinerResource(
            $kuliner->loadCount('ulasan')
                ->loadAvg('ulasan', 'rating')
                ->load($this->relations(includeReviews: true))
        );
    }

    public function showBySlug(string $slug): KulinerResource
    {
        $slug = Str::slug($slug);

        $kuliner = Kuliner::query()
            ->withCount('ulasan')
            ->withAvg('ulasan', 'rating')
            ->whereRaw("LOWER(REPLACE(nama_kuliner, ' ', '-')) LIKE ?", ["{$slug}%"])
            ->firstOrFail()
            ->load($this->relations(includeReviews: true));

        return new KulinerResource($kuliner);
    }

    private function relations(bool $includeReviews = false): array
    {
        $relations = ['kategori', 'daerah.provinsi', 'resep'];

        if (Schema::hasTable('bahan_kuliner')) {
            $relations[] = 'resep.ingredients';
        }
        if (Schema::hasTable('langkah_resep')) {
            $relations[] = 'resep.steps';
        }
        if (Schema::hasTable('sejarah_kuliner')) {
            $relations[] = 'sejarahKuliner';
        }
        if ($includeReviews) {
            $relations['ulasan'] = fn ($query) => $query->orderByDesc(
                Schema::hasColumn('ulasan', 'tanggal_ulasan') ? 'tanggal_ulasan' : 'id_ulasan'
            );
        }

        return $relations;
    }
}
