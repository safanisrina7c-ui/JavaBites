<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KulinerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $historyEntries = collect([$this->sejarah]);
        if ($this->relationLoaded('sejarahKuliner')) {
            $historyEntries = $historyEntries->merge($this->sejarahKuliner->pluck('sejarah'));
        }
        $historyEntries = $historyEntries
            ->filter(fn ($history): bool => is_string($history) && trim($history) !== '')
            ->unique()
            ->values();

        $recipe = $this->whenLoaded('resep', function (): ?array {
            if (! $this->resep) {
                return null;
            }

            $hasIngredients = $this->resep->relationLoaded('ingredients');
            $hasSteps = $this->resep->relationLoaded('steps');

            return [
                'ingredients' => $hasIngredients
                    ? $this->resep->ingredients->map(fn ($ingredient): array => [
                        'name' => $ingredient->nama_bahan,
                        'amount' => $ingredient->jumlah,
                    ])->values()
                    : $this->resep->bahan,
                'steps' => $hasSteps
                    ? $this->resep->steps->map(fn ($step): array => [
                        'number' => $step->nomor_langkah,
                        'instruction' => $step->instruksi,
                    ])->values()
                    : $this->resep->cara_pembuatan,
                'prep_minutes' => $this->resep->getAttribute('waktu_persiapan'),
                'cook_minutes' => $this->resep->getAttribute('waktu_memasak'),
                'servings' => $this->resep->getAttribute('porsi'),
            ];
        });

        return [
            'id' => $this->id_kuliner,
            'name' => $this->nama_kuliner,
            'description' => $this->deskripsi,
            'foto' => $this->foto,
            'image_url' => $this->foto
               ? asset($this->foto)
               : null,
            'history' => $historyEntries->first() ?? $this->deskripsi,
            'history_entries' => $this->whenLoaded('sejarahKuliner', fn () => $historyEntries),
            'category' => $this->whenLoaded('kategori', fn () => $this->kategori?->nama_kategori),
            'location' => $this->whenLoaded('daerah', fn () => $this->daerah ? [
                'district' => $this->daerah->nama_daerah,
                'province' => $this->daerah->provinsi?->nama_provinsi,
            ] : null),
            'recipe' => $recipe,
            'review_count' => $this->when(isset($this->ulasan_count), $this->ulasan_count ?? null),
            'average_rating' => $this->when(isset($this->ulasan_avg_rating), $this->ulasan_avg_rating),
            'reviews' => $this->whenLoaded('ulasan', fn () => $this->ulasan->map(fn ($review): array => [
                'name' => $review->nama_pengguna,
                'rating' => $review->rating,
                'comment' => $review->komentar,
                'date' => $review->getAttribute('tanggal_ulasan'),
            ])->values()),
        ];
    }
}
