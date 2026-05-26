<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'order' => ['required', 'integer'],
        ]);

        // Verify professor ownership
        if ($course->professor_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $course->lessons()->create($request->all());

        return redirect()->route('professor.courses.show', $course->id)
            ->with('success', 'Lesson created successfully!');
    }

    public function toggleComplete(Lesson $lesson)
    {
        $student = Auth::user();

        $progress = LessonProgress::firstOrNew([
            'user_id' => $student->id,
            'lesson_id' => $lesson->id,
        ]);

        if ($progress->completed_at) {
            $progress->completed_at = null;
            $message = 'Lesson marked as incomplete.';
        } else {
            $progress->completed_at = now();
            $message = 'Lesson marked as completed! Keep up the good work.';
        }

        $progress->save();

        return redirect()->route('student.courses.show', ['course' => $lesson->course_id, 'lesson' => $lesson->id])
            ->with('success', $message);
    }
}
