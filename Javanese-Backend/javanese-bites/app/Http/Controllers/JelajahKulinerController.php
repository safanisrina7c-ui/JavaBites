<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use App\Models\Daerah;
use App\Models\Kuliner;
use Illuminate\Http\Request;

class JelajahKulinerController extends Controller
{
    public function index(Request $request)
    {
        $provinsis = Provinsi::all();

        $daerahs = collect();
        $kuliners = collect();

        if ($request->filled('id_provinsi')) {
            $daerahs = Daerah::where(
                'id_provinsi',
                $request->id_provinsi
            )->get();
        }

        if ($request->filled('id_daerah')) {
            $kuliners = Kuliner::with(['daerah.provinsi', 'kategori'])
                ->where('id_daerah', $request->id_daerah)
                ->get();
        }

        return view('jelajah.index', compact(
            'provinsis',
            'daerahs',
            'kuliners'
        ));
    }
}
