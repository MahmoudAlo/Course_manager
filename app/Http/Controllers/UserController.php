<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequset;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Course;

class UserController extends Controller
{
    public function enroll($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return response()->json([
                'message' => 'You are already enrolled.'
            ], 400);
        }

        $user->courses()->attach($course->id, [
            'is_enrollment' => true,
        ]);

        return response()->json([
            'message' => 'Enrollment successful.'
        ]);


    }


    public function changeRole(Request $request, $id)
    {

        $request->validate([
            'role' => 'required|in:admin,teacher,student'
        ]);

        $user = User::findOrFail($id);

        $user->role = $request->role;

        $user->save();

        return response()->json([
            'message' => 'Role updated successfully',
            'user' => $user
        ]);

    }
    public function register(RegisterRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($request->password);
        $user = User::create($validatedData);
        return response()->json(['Masseg' => 'Created Success', 'User Data' => $user]);
    }

    public function login(LoginRequset $request)
    {
        if (Auth::attempt($request->only(['email', 'password']))) {
            $user = User::where('email', $request->email)->firstOrFail();
            $token = $user->createToken('auth_Token')->plainTextToken;
            return response()->json(['message' => 'created succssflly', 'User' => $user, 'Token' => $token], 200);
        } else {
            return response()->json(['massage' => 'invalid email or password'], 401);
        }
    }

    public function logout(Request $request)
    {

        $request->user()->currentAccessToken()->delete();

        return response()->json('logout successflly', 201);
    }
    //-------------------------------CRUD-----------------------------
    public function destroy(string $id)
    {
        try {
            $course = User::findOrFail($id);
            $course->delete();
            return response()->json('User Deleted Successfully', 201);
        } catch (Exception $e) {
            return response()->json(['Message' => 'This User Is Not Exest', 'Erorr' => $e->getMessage()], 404);
        }
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([$request]);
    }

    public function showAllUsers()
    {
        $users = User::all();
        return response()->json($users, 200);
    }

    public function showUserData($id)
    {
        $user = User::firstOrFail($id);
        return response()->json($user, 200);
    }

}
