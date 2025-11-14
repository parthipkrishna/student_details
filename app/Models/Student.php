<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name'];

    public function marks()
    {
        return $this->hasMany(Mark::class);
    }
}
