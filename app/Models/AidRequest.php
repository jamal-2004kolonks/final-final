<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AidRequest extends Model
{
    protected $fillable = [
        'user_id',
        'aid_type_id',
        'status',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function aidType()
    {
        return $this->belongsTo(AidType::class);
    }
}
