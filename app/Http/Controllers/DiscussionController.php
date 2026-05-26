<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiscussionController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:discussions,id'],
        ]);

        $course->discussions()->create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'parent_id' => $request->parent_id,
        ]);

        $activeLesson = $request->query('lesson');

        return redirect()->route(Auth::user()->isStudent() ? 'student.courses.show' : 'professor.courses.show', [
            'course' => $course->id,
            'lesson' => $activeLesson
        ])->with('success', 'Discussion message posted successfully!');
    }
}
