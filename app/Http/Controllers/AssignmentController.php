<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['required', 'date'],
            'points' => ['required', 'integer', 'min:1'],
        ]);

        // Verify professor ownership
        if ($course->professor_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized action.');
        }

        $course->assignments()->create($request->all());

        return redirect()->route('professor.courses.show', $course->id)
            ->with('success', 'Assignment created successfully!');
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $request->validate([
            'content' => ['nullable', 'string'],
            'file_upload' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,txt,png,jpg', 'max:10240'], // 10MB limit
        ]);

        $student = Auth::user();

        // Prevent late submission or duplicates
        $submission = Submission::firstOrNew([
            'assignment_id' => $assignment->id,
            'user_id' => $student->id,
        ]);

        if ($submission->grade !== null) {
            return back()->with('error', 'This submission has already been graded and cannot be updated.');
        }

        // Handle file upload
        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            // For simplicity, store file name in a local directory public/uploads
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $submission->file_path = 'uploads/' . $fileName;
        }

        $submission->content = $request->content;
        $submission->submitted_at = now();
        $submission->save();

        return redirect()->route('student.courses.show', $assignment->course_id)
            ->with('success', 'Your assignment has been submitted successfully!');
    }

    public function showSubmission(Submission $submission)
    {
        $submission->load(['assignment.course', 'user']);
        
        // Verify professor ownership
        if ($submission->assignment->course->professor_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'Access denied.');
        }

        return view('assignments.submission_review', compact('submission'));
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $request->validate([
            'grade' => ['required', 'integer', 'min:0', 'max:' . $submission->assignment->points],
            'feedback' => ['nullable', 'string'],
        ]);

        // Verify professor ownership
        if ($submission->assignment->course->professor_id !== Auth::id()) {
            return back()->with('error', 'Access denied.');
        }

        $submission->update([
            'grade' => $request->grade,
            'feedback' => $request->feedback,
        ]);

        return redirect()->route('professor.courses.show', $submission->assignment->course_id)
            ->with('success', 'Grading for ' . $submission->user->name . ' updated successfully!');
    }
}
