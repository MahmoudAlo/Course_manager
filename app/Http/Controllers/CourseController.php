<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
 
public function getMyCourses(){

    $courses=Course::where('user_id',Auth::id())->get();

    return response()->json($courses,200);
    
}

public function deleteMyCourse($id){
    try{

        $course=Course::where('user_id',Auth::id())->findOrFail($id);
        $course->delete();
        return response()->json('deleted successflly',200);

    }catch(Exception $e){
        return response()->json(['erorr'=>'this Course is not exsit','message'=>$e->getMessage()],404);
    }



}

public function updateMyCourse(UpdateCourseRequest $request ,$id){
    $course = Course::where('user_id',Auth::id())-> findOrFail($id);
    $ValidatedData=$request->validated();
     if ($request->status==='free'){

     $ValidatedData['price']= 0 ;
    }
    $course->update($ValidatedData);
     return response()->json('Course Updated Successfully',200);
}






























    public function index()
    {
        $course = Course::all();
        return $course;
    }

    public function store(StorCourseRequest $request)
    {
        $ValidatedData=$request->validated();
  
        if ($request->status==='free'){

            $ValidatedData['price']= 0 ;
        }
        $course = Course::create($ValidatedData);
        return response()->json($course,201);
        
    }

    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        return response()->json($course,200);
    }

    public function update(UpdateCourseRequest $request, string $id)
    {
        $course = Course::findOrFail($id);
        $ValidatedData=$request->validated();
        if ($request->status==='free'){

            $ValidatedData['price']= 0 ;
        }
        $course->update($ValidatedData);
        return response()->json('Course Updated Successfully',200);
    }
    public function destroy(string $id)
    {
        try{
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json('Course Deleted Successfully',201);
        }
        catch(Exception $e){
            return response()->json(['Message'=>'This Course Is Not Exest','Erorr'=>$e->getMessage()],404);
        }
    }
}
