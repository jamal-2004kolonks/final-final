<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;
    protected $fillable = [
        'first_name',
        'second_name',
        'third_name',
        'fourth_name',
        'national_id',
        'email',
        'birth_date',
        'password',
        'role',
        'phone',
        'status',
        'family_members',
        'area',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class, 'created_by');
    }

    public function aidRecords()
    {
        return $this->hasMany(AidRecord::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
