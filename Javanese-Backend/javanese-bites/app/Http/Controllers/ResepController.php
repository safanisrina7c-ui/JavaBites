<?php

namespace App\Http\Controllers;

use App\Models\Kuliner;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        $reseps = Resep::with($this->recipeRelations())->get();
        $kuliners = Kuliner::all();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $reseps->map(fn (Resep $resep): array => [
                    'id_resep' => $resep->id_resep,
                    'id_kuliner' => $resep->id_kuliner,
                    'nama_kuliner' => $resep->kuliner?->nama_kuliner,
                    'bahan' => $resep->admin_ingredients,
                    'cara_pembuatan' => $resep->admin_steps,
                    'waktu_persiapan' => $resep->waktu_persiapan,
                    'waktu_memasak' => $resep->waktu_memasak,
                    'porsi' => $resep->porsi,
                ]),
                'kuliners' => $kuliners,
            ]);
        }

        return view('resep.index', compact('reseps', 'kuliners'));
    }

    public function create()
    {
        $kuliners = Kuliner::all();

        return view('resep.create', compact('kuliners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->validationRules());

        if ($this->usesNormalizedRecipeTables()) {
            DB::transaction(function () use ($data): void {
                $resep = Resep::create([
                    'id_kuliner' => $data['id_kuliner'],
                    'waktu_persiapan' => $data['waktu_persiapan'],
                    'waktu_memasak' => $data['waktu_memasak'],
                    'porsi' => $data['porsi'],
                ]);

                $resep->ingredients()->createMany(
                    $this->parseIngredients($data['bahan'])
                );

                $resep->steps()->createMany(
                    $this->parseSteps($data['cara_pembuatan'])
                );
            });
        } else {
            Resep::create([
                'id_kuliner' => $data['id_kuliner'],
                'bahan' => $data['bahan'],
                'cara_pembuatan' => $data['cara_pembuatan'],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Resep berhasil ditambahkan.'], 201);
        }

        return redirect('/resep');
    }

    public function edit(Request $request, $id)
    {
        $resep = Resep::with($this->recipeRelations())->findOrFail($id);
        $kuliners = Kuliner::all();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => [
                    'id_resep' => $resep->id_resep,
                    'id_kuliner' => $resep->id_kuliner,
                    'bahan' => $resep->admin_ingredients,
                    'cara_pembuatan' => $resep->admin_steps,
                    'waktu_persiapan' => $resep->waktu_persiapan,
                    'waktu_memasak' => $resep->waktu_memasak,
                    'porsi' => $resep->porsi,
                ],
                'kuliners' => $kuliners,
            ]);
        }

        return view('resep.edit', compact('resep', 'kuliners'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->validationRules());
        $resep = Resep::with($this->recipeRelations())->findOrFail($id);

        if ($this->usesNormalizedRecipeTables()) {
            DB::transaction(function () use ($data, $resep): void {
                $resep->update([
                    'id_kuliner' => $data['id_kuliner'],
                    'waktu_persiapan' => $data['waktu_persiapan'],
                    'waktu_memasak' => $data['waktu_memasak'],
                    'porsi' => $data['porsi'],
                ]);

                $resep->ingredients()->delete();
                $resep->steps()->delete();

                $resep->ingredients()->createMany(
                    $this->parseIngredients($data['bahan'])
                );

                $resep->steps()->createMany(
                    $this->parseSteps($data['cara_pembuatan'])
                );
            });
        } else {
            $resep->update([
                'id_kuliner' => $data['id_kuliner'],
                'bahan' => $data['bahan'],
                'cara_pembuatan' => $data['cara_pembuatan'],
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Resep berhasil diperbarui.']);
        }

        return redirect('/resep');
    }

    public function destroy(Request $request, $id)
    {
        $resep = Resep::findOrFail($id);

        DB::transaction(function () use ($resep): void {
            if ($this->usesNormalizedRecipeTables()) {
                $resep->ingredients()->delete();
                $resep->steps()->delete();
            }

            $resep->delete();
        });

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Resep berhasil dihapus.']);
        }

        return redirect('/resep');
    }

    private function recipeRelations(): array
    {
        $relations = ['kuliner'];

        if ($this->usesNormalizedRecipeTables()) {
            $relations = ['ingredients', 'steps'];
        }

        return $relations;
    }

    private function usesNormalizedRecipeTables(): bool
    {
        return Schema::hasTable('bahan_kuliner')
            && Schema::hasTable('langkah_resep');
    }

    private function validationRules(): array
    {
        $rules = [
            'id_kuliner' => ['required', 'integer', 'exists:kuliner,id_kuliner'],
            'bahan' => ['required', 'string'],
            'cara_pembuatan' => ['required', 'string'],
        ];

        if ($this->usesNormalizedRecipeTables()) {
            $rules += [
                'waktu_persiapan' => ['required', 'integer', 'min:0'],
                'waktu_memasak' => ['required', 'integer', 'min:0'],
                'porsi' => ['required', 'integer', 'min:1'],
            ];
        }

        return $rules;
    }

    private function parseIngredients(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(function (string $line): array {
                [$name, $amount] = array_pad(
                    explode('|', $line, 2),
                    2,
                    'Secukupnya'
                );

                return [
                    'nama_bahan' => trim($name),
                    'jumlah' => trim($amount) ?: 'Secukupnya',
                ];
            })
            ->filter(
                fn (array $ingredient): bool =>
                    $ingredient['nama_bahan'] !== ''
            )
            ->values()
            ->all();
    }

    private function parseSteps(string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', $text))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->map(fn (string $instruction, int $index): array => [
                'nomor_langkah' => $index + 1,
                'instruksi' => $instruction,
            ])
            ->all();
    }
}
