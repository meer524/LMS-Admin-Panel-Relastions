<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use PhpParser\Node\Expr\FuncCall;

class Subject extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'teacher_subject');
    }

    public function courses() {
        return $this->belongsToMany(Course::class, 'course_subject');
    }
}
