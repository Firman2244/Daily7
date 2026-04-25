<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // ==========================================
    // 1. FITUR TOP-UP SALDO
    // ==========================================
    public function topUp(Request $request)
    {
        // Validasi input
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|numeric|min:10000', // Minimal top-up 10rb
        ]);

        $user = User::find($request->user_id);

        // Bungkus dengan DB Transaction agar aman
        DB::transaction(function () use ($user, $request) {
            // Tambah saldo user
            $user->wallet_balance += $request->amount;
            $user->save();

            // Catat riwayat transaksi
            Transaction::create([
                'user_id'     => $user->id,
                'type'        => 'top_up',
                'amount'      => $request->amount,
                'description' => 'Top-up saldo E-Wallet',
                'status'      => 'success',
            ]);
        });

        return response()->json([
            'message'       => 'Top-up berhasil!',
            'saldo_sekarang'=> $user->wallet_balance
        ], 200);
    }

    // ==========================================
    // 2. FITUR TRANSFER PEER-TO-PEER (P2P)
    // ==========================================
    public function transfer(Request $request)
    {
        // Validasi input
        $request->validate([
            'sender_id'      => 'required|exists:users,id',
            'receiver_email' => 'required|email|exists:users,email',
            'amount'         => 'required|numeric|min:1000',
        ]);

        $sender = User::find($request->sender_id);
        $receiver = User::where('email', $request->receiver_email)->first();

        // Cek apakah saldo pengirim cukup
        if ($sender->wallet_balance < $request->amount) {
            return response()->json(['message' => 'Saldo tidak mencukupi!'], 400);
        }

        // Cegah transfer ke diri sendiri
        if ($sender->id === $receiver->id) {
            return response()->json(['message' => 'Tidak bisa transfer ke akun sendiri!'], 400);
        }

        try {
            // Gunakan Database Transaction untuk keamanan sistem keuangan
            DB::transaction(function () use ($sender, $receiver, $request) {

                // 1. Potong saldo pengirim
                $sender->wallet_balance -= $request->amount;
                $sender->save();

                // 2. Tambah saldo penerima
                $receiver->wallet_balance += $request->amount;
                $receiver->save();

                // 3. Catat transaksi untuk Pengirim
                Transaction::create([
                    'user_id'     => $sender->id,
                    'type'        => 'transfer',
                    'amount'      => $request->amount,
                    'description' => 'Transfer keluar ke ' . $receiver->email,
                    'status'      => 'success',
                ]);

                // 4. Catat transaksi untuk Penerima
                Transaction::create([
                    'user_id'     => $receiver->id,
                    'type'        => 'transfer',
                    'amount'      => $request->amount,
                    'description' => 'Terima dana dari ' . $sender->email,
                    'status'      => 'success',
                ]);
            });

            return response()->json([
                'message'       => 'Transfer berhasil!',
                'sisa_saldo'    => $sender->wallet_balance
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Transaksi gagal, sistem melakukan rollback.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
