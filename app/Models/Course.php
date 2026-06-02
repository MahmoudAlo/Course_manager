<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'description', 'status', 'thumbnail', 'total_time', 'price', 'category_id'];
    public function category()
    {

        return $this->belongsToMany(Category::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_course')->withPivot('is_enrollment');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

}
