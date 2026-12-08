<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['instructor_name', 'target_audience', 'title', 'message'];
}
