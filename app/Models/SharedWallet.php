<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedWallet extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // 1 Dompet patungan bisa punya banyak User (Many-to-Many)
    public function users() {
        return $this->belongsToMany(User::class)->withPivot('role');
    }

    public function withdrawals() {
        return $this->hasMany(SharedWithdrawal::class);
    }
}
