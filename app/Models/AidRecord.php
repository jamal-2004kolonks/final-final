<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AidRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_id',
        'aid_type_id',
        'user_id',
        'quantity',
        'date',
        'location',
        'notes',
        'receipt_generated',
    ];

    public function beneficiary()
    {
        return $this->belongsTo(User::class, 'beneficiary_id');
    }

    public function aidType()
    {
        return $this->belongsTo(AidType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
