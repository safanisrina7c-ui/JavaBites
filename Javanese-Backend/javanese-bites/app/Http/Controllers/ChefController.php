<?php

namespace App\Http\Controllers;

use App\Models\Chef;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChefController extends Controller
{
    public function index(Request $request)
    {
        $chefs = Chef::withCount('classes')
            ->latest()
            ->paginate(10);

        if ($request->expectsJson()) {
            $chefs->getCollection()->transform(function (Chef $chef): Chef {
                $chef->photo_url = $chef->photo_path
                    ? url(Storage::disk('public')->url($chef->photo_path))
                    : null;

                return $chef;
            });

            return response()->json(['data' => $chefs]);
        }

        return view('admin.chefs.index', compact('chefs'));
    }

    public function create()
    {
        return view('admin.chefs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'required|string',
            'expertise' => 'required|string',
            'experience_years' => 'required|integer|min:0|max:100',
            'specialization' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')
                ->store('chefs', 'public');
        }

        unset($validated['photo']);

        $validated['is_active'] = $request->boolean('is_active');

        Chef::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data chef berhasil ditambahkan.',
            ], 201);
        }

        return redirect()
            ->route('chefs.index')
            ->with('success', 'Data chef berhasil ditambahkan.');
    }

    public function edit(Request $request, Chef $chef)
    {
        if ($request->expectsJson()) {
            $chef->photo_url = $chef->photo_path
                ? url(Storage::disk('public')->url($chef->photo_path))
                : null;

            return response()->json(['data' => $chef]);
        }

        return view('admin.chefs.edit', compact('chef'));
    }

    public function update(Request $request, Chef $chef)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bio' => 'required|string',
            'expertise' => 'required|string',
            'experience_years' => 'required|integer|min:0|max:100',
            'specialization' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($chef->photo_path) {
                Storage::disk('public')->delete($chef->photo_path);
            }

            $validated['photo_path'] = $request->file('photo')
                ->store('chefs', 'public');
        }

        unset($validated['photo']);

        $validated['is_active'] = $request->boolean('is_active');

        $chef->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data chef berhasil diperbarui.',
                'data' => $chef->fresh(),
            ]);
        }

        return redirect()
            ->route('chefs.index')
            ->with('success', 'Data chef berhasil diperbarui.');
    }

    public function destroy(Request $request, Chef $chef)
    {
        if ($chef->classes()->exists()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Chef sudah memiliki kelas. Nonaktifkan chef jika tidak ingin menampilkannya.',
                ], 422);
            }

            return redirect()
                ->route('chefs.index')
                ->with('error', 'Chef sudah memiliki kelas. Nonaktifkan chef jika tidak ingin menampilkannya.');
        }

        if ($chef->photo_path) {
            Storage::disk('public')->delete($chef->photo_path);
        }

        $chef->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Data chef berhasil dihapus.']);
        }

        return redirect()
            ->route('chefs.index')
            ->with('success', 'Data chef berhasil dihapus.');
    }

    public function toggleStatus(Request $request, Chef $chef)
    {
        $chef->update([
            'is_active' => !$chef->is_active,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status chef berhasil diperbarui.',
                'data' => $chef->fresh(),
            ]);
        }

        return redirect()
            ->route('chefs.index')
            ->with('success', 'Status chef berhasil diperbarui.');
    }
}
