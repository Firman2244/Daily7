<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Langganan ini milik 1 User
    public function user() {
        return $this->belongsTo(User::class);
    }
}
