<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SharedWallet;
use App\Models\SharedWithdrawal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $firman = User::create([
            'name' => 'Firman Maulana Bhagaskara',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
            'wallet_balance' => 5000000,
        ]);

        $zahran = User::create([
            'name' => 'Zahran',
            'phone' => '089876543210',
            'password' => Hash::make('password123'),
            'wallet_balance' => 1500000,
        ]);

        $wallet = SharedWallet::create([
            'name' => 'Kas Kontrakan',
            'shared_balance' => 450000,
            'required_approvals' => 2,
        ]);

        $wallet->users()->attach([$firman->id, $zahran->id]);

        SharedWithdrawal::create([
            'shared_wallet_id' => $wallet->id,
            'requester_id' => $zahran->id,
            'amount' => 150000,
            'current_approvals' => 1,
            'status' => 'pending',
        ]);
    }
}
