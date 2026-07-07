<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'second_name',
        'third_name',
        'fourth_name',
        'id_number',
        'phone',
        'birth_date',
        'family_members',
        'area',
        'address',
        'status',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function aidRecords()
    {
        return $this->hasMany(AidRecord::class);
    }
}
