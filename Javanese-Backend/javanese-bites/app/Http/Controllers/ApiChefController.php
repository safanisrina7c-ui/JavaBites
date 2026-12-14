<?php

namespace App\Http\Controllers;

use App\Models\Chef;

class ApiChefController extends Controller
{
    public function index()
    {
        $chefs = Chef::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(function ($chef) {
                return [
                    'id' => $chef->id,
                    'name' => $chef->name,
                    'photo_url' => asset($chef->photo_path),
                    'bio' => $chef->bio,
                    'description' => $chef->description,
                    'featured_dishes' => $chef->featured_dishes,
                    'expertise' => $chef->expertise,
                    'experience_years' => $chef->experience_years,
                    'specialization' => $chef->specialization,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $chefs
        ]);
    }
}