<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Transaction;
use App\Models\SharedWallet;
use App\Models\SharedWithdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| API Routes - E-Wallet Pro (Real Database Edition)
|--------------------------------------------------------------------------
*/

// 1. AUTH & PROFILE
Route::post('/login', function(Request $request) {
    $phone = $request->phone;
    $user = User::where('phone', $phone)->first();
    if (!$user) return response()->json(['message' => 'Nomor HP tidak terdaftar'], 404);
    return response()->json($user);
});

Route::get('/user/{id}', function($id) {
    // Ngambil user sekalian dompet patungan yang dia ikuti
    return User::with('sharedWallets')->find($id);
});

Route::put('/user/{id}', function(Request $request, $id) {
    $user = User::find($id);
    $user->update(['name' => $request->name]);
    return response()->json(['message' => 'Profil diperbarui']);
});

// 2. CORE TRANSACTIONS (TRANSFER & TOPUP)
Route::post('/check-user', function(Request $request) {
    $user = User::where('phone', $request->phone)->first();
    if (!$user) return response()->json(['message' => 'Nomor HP tidak ditemukan'], 404);
    return response()->json(['name' => $user->name, 'phone' => $user->phone, 'id' => $user->id]);
});

Route::post('/transfer-phone', function(Request $request) {
    return DB::transaction(function() use ($request) {
        $sender = User::find($request->sender_id);
        $receiver = User::where('phone', $request->receiver_phone)->first();

        if (!$receiver) return response()->json(['message' => 'Penerima tidak ditemukan'], 404);
        if ($sender->wallet_balance < $request->amount) return response()->json(['message' => 'Saldo tidak cukup'], 400);

        // Update Saldo
        $sender->decrement('wallet_balance', $request->amount);
        $receiver->increment('wallet_balance', $request->amount);

        // Catat Riwayat
        Transaction::create([
            'user_id' => $sender->id, 'type' => 'transfer', 'amount' => $request->amount,
            'description' => 'Transfer ke ' . $receiver->name, 'status' => 'success'
        ]);
        Transaction::create([
            'user_id' => $receiver->id, 'type' => 'transfer', 'amount' => $request->amount,
            'description' => 'Terima dari ' . $sender->name, 'status' => 'success'
        ]);

        return response()->json(['message' => 'Transfer Berhasil!']);
    });
});

Route::post('/topup', function(Request $request) {
    $user = User::find($request->user_id);
    $user->increment('wallet_balance', $request->amount);
    Transaction::create([
        'user_id' => $user->id, 'type' => 'top_up', 'amount' => $request->amount,
        'description' => 'Top Up Saldo', 'status' => 'success'
    ]);
    return response()->json(['message' => 'Top Up Berhasil!']);
});

// 3. SHARED WALLET (REAL LOGIC)

// Ambil data kas & permintaan pencairan
Route::get('/shared-data/{userId}', function($userId) {
    $user = User::with('sharedWallets')->find($userId);

    // Cari dompet kas pertama yang diikuti user
    $wallet = $user->sharedWallets->first();

    if (!$wallet) return response()->json(['wallet' => null, 'requests' => []]);

    // Ambil permintaan pencairan yang masih pending di kas tersebut
    $requests = SharedWithdrawal::where('shared_wallet_id', $wallet->id)
        ->where('status', 'pending')
        ->get()
        ->map(function($req) {
            $requester = User::find($req->requester_id);
            return [
                'id' => $req->id,
                'requester_name' => $requester->name,
                'amount' => $req->amount,
                'current_approvals' => $req->current_approvals,
                'required_approvals' => 2 // Bisa dibuat dinamis nanti
            ];
        });

    return response()->json(['wallet' => $wallet, 'requests' => $requests]);
});

// Undang Anggota (Nambah ke tabel pivot)
Route::post('/shared/invite', function(Request $request) {
    $targetUser = User::where('phone', $request->phone)->first();
    if (!$targetUser) return response()->json(['message' => 'User tidak ditemukan'], 404);

    $wallet = SharedWallet::first(); // Demo: masukin ke kas yg ada

    // Cek apakah sudah jadi anggota
    if ($targetUser->sharedWallets()->where('shared_wallet_id', $wallet->id)->exists()) {
        return response()->json(['message' => 'Sudah menjadi anggota'], 400);
    }

    $wallet->users()->attach($targetUser->id, ['role' => 'member']);
    return response()->json(['message' => 'Berhasil menambahkan ' . $targetUser->name]);
});

// Setujui Pencairan (Flow Dana Real)
Route::post('/shared/approve/{id}', function($id) {
    return DB::transaction(function() use ($id) {
        $withdrawal = SharedWithdrawal::find($id);
        if (!$withdrawal || $withdrawal->status !== 'pending') {
            return response()->json(['message' => 'Permintaan tidak valid'], 400);
        }

        $wallet = SharedWallet::find($withdrawal->shared_wallet_id);
        $withdrawal->increment('current_approvals');

        // Jika persetujuan mencapai target (misal: 2 orang)
        if ($withdrawal->current_approvals >= $wallet->required_approvals) {
            if ($wallet->shared_balance < $withdrawal->amount) {
                return response()->json(['message' => 'Saldo kas tidak cukup'], 400);
            }

            // 1. Potong Saldo Kas
            $wallet->decrement('shared_balance', $withdrawal->amount);

            // 2. Tambah Saldo User yang minta
            $requester = User::find($withdrawal->requester_id);
            $requester->increment('wallet_balance', $withdrawal->amount);

            // 3. Update status & catat riwayat
            $withdrawal->update(['status' => 'approved']);
            Transaction::create([
                'user_id' => $requester->id, 'type' => 'shared_wallet', 'amount' => $withdrawal->amount,
                'description' => 'Pencairan Kas: ' . $wallet->name, 'status' => 'success'
            ]);

            return response()->json(['message' => 'Kas Cair ke Saldo Utama!']);
        }

        return response()->json(['message' => 'Disetujui, menunggu anggota lain.']);
    });
});

Route::post('/shared/reject/{id}', function($id) {
    SharedWithdrawal::where('id', $id)->update(['status' => 'rejected']);
    return response()->json(['message' => 'Permintaan ditolak']);
});

// 4. LAIN-LAIN
Route::get('/transactions/{userId}', function($userId) {
    return Transaction::where('user_id', $userId)->latest()->limit(10)->get();
});

Route::get('/subscriptions/{userId}', function($userId) {
    // Return dummy data biar ga error frontendnya
    return response()->json(['data' => [
        ['service_name' => 'Spotify Family', 'billing_amount' => 12500],
        ['service_name' => 'Netflix Premium', 'billing_amount' => 45000]
    ]]);
});
