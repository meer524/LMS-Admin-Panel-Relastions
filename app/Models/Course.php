<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    # many-to-many relation 
    public function subjects() {
        return $this->belongsToMany(Subject::class, 'course_subject');
    }

    public function students() {
        return $this->hasMany(Student::class);     #  Course has many students
    }
}
