<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpendingLimit extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Limit pengeluaran ini milik 1 User
    public function user() {
        return $this->belongsTo(User::class);
    }
}
