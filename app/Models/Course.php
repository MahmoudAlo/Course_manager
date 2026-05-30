<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name','description','status','thumbnail','total_time','price','category_id'];
    public function category (){
    
       return $this->belongsToMany(Category::class,'user_course');
    }
    public function user(){
        return $this->belongsToMany(User::class);
    }

    public function lesson(){
        return $this->hasMany(Lesson::class);
    }

}
