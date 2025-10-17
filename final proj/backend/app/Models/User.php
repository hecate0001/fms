<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'employee_id',
        'email',
        'phone_number',
        'address',
        'role',
        'password',
        'hire_date',
        'avatar_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'hire_date' => 'date',
        ];
    }

    // 🔑 Auto-generate Employee ID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->employee_id)) {
                // Get the last employee_id
                $lastUser = self::orderBy('id', 'desc')->first();

                $lastNumber = 0;
                if ($lastUser && $lastUser->employee_id) {
                    // Extract numeric part (after EMP-)
                    $lastNumber = intval(substr($lastUser->employee_id, 4));
                }

                // Increment and format as EMP-0001
                $user->employee_id = 'EMP-' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
