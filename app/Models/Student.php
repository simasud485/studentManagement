<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    //
    use HasFactory;
    use SoftDeletes;

    // if we don't want to display some specific column name in results
    protected $hidden = ['user_id'];

    public function scopeMale($query, $age)
    {
        return $query->where('gender', 'm')->where('age', $age);
    }

    public function scopeFemale($query)
    {
        return $query->where('gender', 'f');
    }
}
