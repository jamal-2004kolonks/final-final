<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'donated_at',
    ];

    protected $dates = ['donated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
