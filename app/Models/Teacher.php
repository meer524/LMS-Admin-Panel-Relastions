<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
     public $guarded = [];

    // Many-to-Many with Subjects, many-to-many used just for show subjects in teachers.index and in create
    public function subjects() {
        return $this->belongsToMany(Subject::class, 'teacher_subject');
    }
}
