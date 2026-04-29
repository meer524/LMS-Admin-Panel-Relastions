<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $guarded = [];

    # one-to-one relation 
    public function course() {
        return $this->belongsTo(Course::class, 'course_id');       # Student belongs to a course
    }

}
