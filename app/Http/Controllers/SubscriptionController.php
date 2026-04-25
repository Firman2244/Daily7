<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\User;

class SubscriptionController extends Controller
{
    // ==========================================
    // 1. LIHAT DAFTAR LANGGANAN
    // ==========================================
    public function index($userId)
    {
        // Cari user beserta daftar langganannya
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan'], 404);
        }

        $subscriptions = $user->subscriptions;

        return response()->json([
            'message' => 'Daftar Langganan',
            'data'    => $subscriptions
        ], 200);
    }

    // ==========================================
    // 2. TAMBAH LANGGANAN BARU (Otomatis/Manual)
    // ==========================================
    public function store(Request $request)
    {
        $request->validate([
            'user_id'        => 'required|exists:users,id',
            'service_name'   => 'required|string',
            'billing_amount' => 'required|numeric',
            'billing_date'   => 'required|integer|min:1|max:31', // Tanggal tagihan
        ]);

        $subscription = Subscription::create([
            'user_id'        => $request->user_id,
            'service_name'   => $request->service_name,
            'billing_amount' => $request->billing_amount,
            'billing_date'   => $request->billing_date,
            'is_blocked'     => false, // Default: aktif
        ]);

        return response()->json([
            'message' => 'Langganan berhasil didaftarkan!',
            'data'    => $subscription
        ], 201);
    }

    // ==========================================
    // 3. BLOKIR/BUKA BLOKIR POTONGAN OTOMATIS
    // ==========================================
    public function toggleBlock($id)
    {
        $subscription = Subscription::find($id);

        if (!$subscription) {
            return response()->json(['message' => 'Langganan tidak ditemukan'], 404);
        }

        // Balik status is_blocked (kalau true jadi false, kalau false jadi true)
        $subscription->is_blocked = !$subscription->is_blocked;
        $subscription->save();

        $status = $subscription->is_blocked ? 'diblokir' : 'diaktifkan kembali';

        return response()->json([
            'message' => "Potongan otomatis untuk {$subscription->service_name} telah {$status}.",
            'data'    => $subscription
        ], 200);
    }
}
