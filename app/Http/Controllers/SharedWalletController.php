<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SharedWallet;
use App\Models\SharedWithdrawal;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class SharedWalletController extends Controller
{
    // 1. AJUKAN PENCAIRAN DANA
    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'shared_wallet_id' => 'required|exists:shared_wallets,id',
            'requester_id'     => 'required|exists:users,id',
            'amount'           => 'required|numeric|min:10000',
        ]);

        $wallet = SharedWallet::find($request->shared_wallet_id);

        if ($wallet->shared_balance < $request->amount) {
            return response()->json(['message' => 'Saldo kas tidak mencukupi!'], 400);
        }

        $withdrawal = SharedWithdrawal::create([
            'shared_wallet_id'  => $wallet->id,
            'requester_id'      => $request->requester_id,
            'amount'            => $request->amount,
            'current_approvals' => 0,
            'status'            => 'pending',
        ]);

        return response()->json(['message' => 'Permintaan pencairan dibuat.', 'data' => $withdrawal], 201);
    }

    // 2. BERIKAN PERSETUJUAN (APPROVE)
    public function approveWithdrawal($withdrawalId)
    {
        $withdrawal = SharedWithdrawal::find($withdrawalId);

        if (!$withdrawal || $withdrawal->status !== 'pending') {
            return response()->json(['message' => 'Permintaan tidak valid.'], 400);
        }

        $wallet = SharedWallet::find($withdrawal->shared_wallet_id);

        DB::transaction(function () use ($withdrawal, $wallet) {
            $withdrawal->current_approvals += 1;

            if ($withdrawal->current_approvals >= $wallet->required_approvals) {
                $withdrawal->status = 'approved';

                // Potong saldo kas
                $wallet->shared_balance -= $withdrawal->amount;
                $wallet->save();

                // Tambah saldo penerima
                $requester = User::find($withdrawal->requester_id);
                $requester->wallet_balance += $withdrawal->amount;
                $requester->save();

                // CATAT KE RIWAYAT TRANSAKSI USER
                Transaction::create([
                    'user_id'     => $requester->id,
                    'type'        => 'shared_wallet',
                    'amount'      => $withdrawal->amount,
                    'description' => 'Pencairan Kas: ' . $wallet->name,
                    'status'      => 'success',
                ]);
            }
            $withdrawal->save();
        });

        return response()->json([
            'message' => $withdrawal->status === 'approved' ? 'Dana berhasil cair ke dompet!' : 'Persetujuan berhasil dicatat.'
        ]);
    }
}
