<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'unit_code',
        'unit_title',
        'title',
        'instructions',
        'file_path',
        'due_date',
        'max_marks',
        'status'
    ];

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
