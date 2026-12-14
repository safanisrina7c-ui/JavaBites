<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Mengambil riwayat transaksi kelas memasak milik user yang sedang login
        // Disesuaikan dengan tabel class_payments, class_enrollments, dan cooking_classes
        $transactions = DB::table('class_payments')
            ->join('class_enrollments', 'class_payments.enrollment_id', '=', 'class_enrollments.id')
            ->join('cooking_classes', 'class_enrollments.cooking_class_id', '=', 'cooking_classes.id')
            ->where('class_enrollments.user_id', $user->id)
            ->select(
                'class_payments.id as payment_id',
                'cooking_classes.title as class_name',
                'class_payments.amount',
                'class_payments.status',
                'class_payments.created_at'
            )
            ->orderBy('class_payments.created_at', 'desc')
            ->get();

        return view('profile.index', compact('user', 'transactions'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}