<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedWithdrawal extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function sharedWallet() {
        return $this->belongsTo(SharedWallet::class);
    }

    // Mengarah ke User yang me-request pencairan dana
    public function requester() {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
