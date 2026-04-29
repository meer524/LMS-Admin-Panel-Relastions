<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $guarded = [];

   // One-to-Many relationship with Teachers
  public function teachers() {

    return $this->hasmany(Teacher::class);
  }
}
