<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use App\Models\ClassPayment;
use App\Models\Daerah;
use App\Models\Favorit;
use App\Models\Kategori;
use App\Models\Kuliner;
use App\Models\Provinsi;
use App\Models\PesanBantuan;
use App\Models\Resep;
use App\Models\Ulasan;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $favoriteAnalytics = $this->getFavoriteAnalytics();
        $regularUsers = User::query()->where('is_admin', false)->count();
        $regionRecords = Daerah::query()->count();
        $uniqueRegions = DB::query()
            ->fromSub(
                Daerah::query()
                    ->select('id_provinsi', 'nama_daerah')
                    ->groupBy('id_provinsi', 'nama_daerah'),
                'unique_regions'
            )
            ->count();
        $places = (Schema::hasTable('restoran') ? DB::table('restoran')->count() : 0)
            + (Schema::hasTable('umkm') ? DB::table('umkm')->count() : 0);

        $stats = [
            'culinary' => Kuliner::query()->count(),
            'regions' => $uniqueRegions,
            'places' => $places,
            'users' => $regularUsers,
            'recipes' => Resep::query()->count(),
            'favorites' => Favorit::query()->count(),
        ];

        $sectionCounts = [
            'kuliners' => $stats['culinary'],
            'reseps' => $stats['recipes'],
            'kategoris' => Kategori::query()->count(),
            'daerahs' => $regionRecords,
            'provinsis' => Provinsi::query()->count(),
            'ulasans' => Ulasan::query()->count(),
            'chefs' => Chef::query()->count(),
            'users' => $regularUsers,
            'payments' => ClassPayment::query()
                ->where('status', ClassPayment::STATUS_PENDING_REVIEW)
                ->count(),
            'support' => PesanBantuan::query()->count(),
            'profile' => null,
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'data' => [
                    'stats' => $stats,
                    'section_counts' => $sectionCounts,
                    'charts' => $favoriteAnalytics['charts'],
                ],
            ]);
        }

        return view('dashboard', [
            'stats' => $stats,
            'topKuliners' => $favoriteAnalytics['top_kuliners'],
            'otherKuliners' => $favoriteAnalytics['other_kuliners'],
        ]);
    }

    /**
     * Build dashboard graphs from favorite records actually saved in the database.
     *
     * @return array{
     *     charts: array{
     *         favorites_by_month: array{labels: array<int, string>, series: array<int, array{label: string, data: array<int, int>}>},
     *         favorites_by_region: array{labels: array<int, string>, values: array<int, int>}
     *     },
     *     top_kuliners: Collection,
     *     other_kuliners: Collection
     * }
     */
    private function getFavoriteAnalytics(): array
    {
        $now = CarbonImmutable::now();
        $monthStart = $now->startOfMonth()->subMonths(5);
        $monthEnd = $now->endOfMonth();
        $months = collect(range(0, 5))
            ->map(fn (int $offset): CarbonImmutable => $monthStart->addMonths($offset));
        $monthLabels = $months
            ->map(fn (CarbonImmutable $month): string => $month->format('Y-m'))
            ->all();

        $recentFavorites = DB::table('favorit')
            ->join('kuliner', 'favorit.id_kuliner', '=', 'kuliner.id_kuliner')
            ->whereBetween('favorit.created_at', [
                $monthStart->startOfDay()->toDateTimeString(),
                $monthEnd->endOfDay()->toDateTimeString(),
            ])
            ->select([
                'favorit.created_at',
                'kuliner.id_kuliner',
                'kuliner.nama_kuliner',
            ])
            ->get();

        $topRecentFoods = $recentFavorites
            ->groupBy('id_kuliner')
            ->map(fn (Collection $favorites): int => $favorites->count())
            ->sortDesc()
            ->take(3)
            ->keys();

        $monthlySeries = $topRecentFoods
            ->map(function ($foodId) use ($recentFavorites, $monthLabels): array {
                $foodFavorites = $recentFavorites->where('id_kuliner', $foodId);
                $foodName = (string) $foodFavorites->first()->nama_kuliner;
                $countsByMonth = $foodFavorites->countBy(
                    fn (object $favorite): string => CarbonImmutable::parse(
                        $favorite->created_at
                    )->format('Y-m')
                );

                return [
                    'label' => $foodName,
                    'data' => array_map(
                        fn (string $month): int => (int) ($countsByMonth[$month] ?? 0),
                        $monthLabels
                    ),
                ];
            })
            ->values()
            ->all();

        $favoriteCountsByFood = DB::table('favorit')
            ->join('kuliner', 'favorit.id_kuliner', '=', 'kuliner.id_kuliner')
            ->select(
                'kuliner.id_kuliner',
                'kuliner.nama_kuliner',
                DB::raw('COUNT(favorit.id_favorit) as jumlah_favorit')
            )
            ->groupBy('kuliner.id_kuliner', 'kuliner.nama_kuliner')
            ->orderByDesc('jumlah_favorit')
            ->orderBy('kuliner.nama_kuliner')
            ->get();

        $favoritesByRegion = DB::table('favorit')
            ->join('kuliner', 'favorit.id_kuliner', '=', 'kuliner.id_kuliner')
            ->leftJoin(
                'kota_kabupaten',
                'kuliner.id_daerah',
                '=',
                'kota_kabupaten.id_daerah'
            )
            ->selectRaw(
                "COALESCE(kota_kabupaten.nama_daerah, 'Tidak diketahui') as region, COUNT(favorit.id_favorit) as total"
            )
            ->groupBy('kota_kabupaten.nama_daerah')
            ->orderByDesc('total')
            ->orderBy('region')
            ->get();

        $topRegions = $favoritesByRegion->take(5);
        $otherRegionCount = (int) $favoritesByRegion->skip(5)->sum('total');
        $regionLabels = $topRegions
            ->pluck('region')
            ->map(fn ($region): string => (string) $region)
            ->values()
            ->all();
        $regionValues = $topRegions
            ->pluck('total')
            ->map(fn ($total): int => (int) $total)
            ->values()
            ->all();

        if ($otherRegionCount > 0) {
            $regionLabels[] = 'Daerah lainnya';
            $regionValues[] = $otherRegionCount;
        }

        return [
            'charts' => [
                'favorites_by_month' => [
                    'labels' => $monthLabels,
                    'series' => $monthlySeries,
                ],
                'favorites_by_region' => [
                    'labels' => $regionLabels,
                    'values' => $regionValues,
                ],
            ],
            'top_kuliners' => $favoriteCountsByFood->take(10)->values(),
            'other_kuliners' => $favoriteCountsByFood->skip(10)->values(),
        ];
    }
}
