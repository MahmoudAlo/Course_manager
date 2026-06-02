<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Exception;

class LessonController extends Controller
{

    public function showLessonesInCourse($course_id)
    {
        $lesson = Lesson::where($course_id, 'course_id');
        return response()->json($lesson);
    }


    public function store(StoreLessonRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('pdfs', 'public');
        }

        $lesson = Lesson::create($data);
        return response()->json($lesson);
    }

    public function update(UpdateLessonRequest $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        $data = $request->validated();

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        if ($request->hasFile('pdf')) {
            $data['pdf'] = $request->file('pdf')->store('pdfs', 'public');
        }

        $lesson->update($data);


        return response()->json([
            'message' => 'Updated successfully',
            'lesson' => $lesson
        ]);
    }


    public function destroy($id)
    {
        try {
            $lesson = Lesson::findOrFail($id);
            $lesson->delete();
            return response()->json('Lesson Deleted Successfully', 200);
        } catch (Exception $e) {
            return response()->json(['Message' => 'This Course Is Not Exest', 'Erorr' => $e->getMessage()], 404);
        }
    }
}
