<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'admission_no',
        'full_name',
        'email',
        'phone_number',
        'date_of_birth',
        'admission_date',
        'parent_name',
        'parent_phone',
        'department',
        'course',
        'photo_path',
        'status',
        'qr_token',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($student) {
            if (empty($student->qr_token)) {
                $student->qr_token = (string) Str::uuid();
            }
            if (empty($student->password)) {
                $student->password = bcrypt('123456'); // Default default password
            }
        });
    }
}
