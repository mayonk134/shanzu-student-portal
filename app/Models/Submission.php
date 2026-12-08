<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'assignment_id',
        'admission_no',
        'student_name',
        'file_name',
        'file_path',
        'score',
        'grade',
        'remarks'
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}
