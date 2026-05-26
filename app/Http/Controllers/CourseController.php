<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // Professor Course Directory
    public function professorCourses()
    {
        $professor = Auth::user();
        $courses = Course::where('professor_id', $professor->id)
            ->withCount(['studentsEnrolled', 'lessons'])
            ->orderBy('code')
            ->get();
            
        $departments = Department::orderBy('name')->get();

        return view('courses.professor_index', compact('courses', 'departments'));
    }

    public function storeCourse(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses'],
            'description' => ['nullable', 'string'],
            'department_id' => ['required', 'exists:departments,id'],
        ]);

        Course::create([
            'title' => $request->title,
            'code' => $request->code,
            'description' => $request->description,
            'department_id' => $request->department_id,
            'professor_id' => Auth::id(),
        ]);

        return redirect()->route('professor.courses')
            ->with('success', 'Course ' . $request->code . ' created successfully! You can now add lessons and assignments.');
    }

    public function showProfessorCourse(Course $course)
    {
        // Abort if the professor is not teaching this course
        if ($course->professor_id !== Auth::id()) {
            return redirect()->route('dashboard')->with('error', 'You are not the instructor for this course.');
        }

        $course->load(['lessons', 'assignments', 'studentsEnrolled']);
        
        // Get student submissions for this course's assignments
        $submissions = Submission::whereIn('assignment_id', $course->assignments->pluck('id'))
            ->with(['assignment', 'user'])
            ->orderBy('submitted_at', 'desc')
            ->get();

        return view('courses.professor_show', compact('course', 'submissions'));
    }

    // Student Course Directory
    public function studentCourses()
    {
        $student = Auth::user();
        
        // Get courses enrolled in
        $enrolledCourses = Course::whereHas('studentsEnrolled', function ($query) use ($student) {
            $query->where('user_id', $student->id);
        })->with(['professor', 'department'])->get();

        // Get courses NOT enrolled in
        $availableCourses = Course::whereDoesntHave('studentsEnrolled', function ($query) use ($student) {
            $query->where('user_id', $student->id);
        })->with(['professor', 'department'])->get();

        return view('courses.student_index', compact('enrolledCourses', 'availableCourses'));
    }

    public function showStudentCourse(Course $course)
    {
        $student = Auth::user();

        // Verify enrollment
        $isEnrolled = Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->exists();
        if (!$isEnrolled) {
            return redirect()->route('student.courses')->with('error', 'You must be enrolled in this course to view its classroom.');
        }

        $course->load(['lessons', 'assignments', 'professor']);
        
        // Select active lesson (default to first lesson or lesson from request query)
        $activeLessonId = request()->query('lesson');
        $activeLesson = null;

        if ($activeLessonId) {
            $activeLesson = Lesson::where('course_id', $course->id)->find($activeLessonId);
        }

        if (!$activeLesson) {
            $activeLesson = $course->lessons->first();
        }

        // Get lesson completions
        $completedLessonIds = LessonProgress::where('user_id', $student->id)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->toArray();

        // Get student submissions for grading checklist
        $submissions = Submission::where('user_id', $student->id)
            ->whereIn('assignment_id', $course->assignments->pluck('id'))
            ->get()
            ->keyBy('assignment_id');

        // Discussions forum for the course
        $discussions = $course->discussions()
            ->whereNull('parent_id')
            ->with(['user', 'replies.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('courses.student_show', compact('course', 'activeLesson', 'completedLessonIds', 'submissions', 'discussions'));
    }

    public function showCheckout(Course $course)
    {
        $student = Auth::user();

        // Verify not already enrolled
        $isEnrolled = Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->exists();
        if ($isEnrolled) {
            return redirect()->route('student.courses.show', $course->id)->with('error', 'You are already enrolled in this course.');
        }

        return view('courses.checkout', compact('course'));
    }

    public function enroll(Request $request, Course $course)
    {
        $student = Auth::user();

        // Check if course has a price
        if ($course->price > 0) {
            $request->validate([
                'card_number' => ['required', 'string', 'min:15', 'max:19'],
                'card_name' => ['required', 'string', 'max:255'],
                'expiry' => ['required', 'string', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2})$/'],
                'cvv' => ['required', 'string', 'min:3', 'max:4'],
            ], [
                'card_number.required' => 'Please provide a valid Credit Card Number.',
                'card_number.min' => 'Credit Card Number must be at least 15 digits.',
                'card_name.required' => 'Please enter the Cardholder Name.',
                'expiry.regex' => 'Please enter a valid expiry date (MM/YY).',
                'cvv.min' => 'CVV must be 3 or 4 digits.',
            ]);
        }

        Enrollment::firstOrCreate([
            'user_id' => $student->id,
            'course_id' => $course->id,
        ]);

        $message = $course->price > 0 
            ? 'Payment of $' . number_format($course->price, 2) . ' processed successfully! Course ' . $course->code . ' unlocked.'
            : 'Successfully enrolled in ' . $course->code . '! Welcome to the classroom.';

        return redirect()->route('student.courses.show', $course->id)
            ->with('success', $message);
    }
}
