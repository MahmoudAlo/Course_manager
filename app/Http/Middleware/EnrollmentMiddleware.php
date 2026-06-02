<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnrollmentMiddleware
{


    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        $courseId = $request->course_id;

        $course = $user->courses()
            ->where('courses.id', $courseId)
            ->first();

        if (!$course || !$course->pivot->is_enrollment) {
            abort(403, 'Not enrolled');
        }

        return $next($request);
    }
}
