<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Assignment;
use App\Models\LessonProgress;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isProfessor()) {
            return $this->professorDashboard();
        } else {
            return $this->studentDashboard();
        }
    }

    private function adminDashboard()
    {
        $stats = [
            'departments' => Department::count(),
            'courses' => Course::count(),
            'professors' => User::where('role', 'professor')->count(),
            'students' => User::where('role', 'student')->count(),
        ];

        $users = User::orderBy('name')->get();
        $courses = Course::with(['department', 'professor'])->orderBy('code')->get();
        $departments = Department::orderBy('name')->get();

        return view('dashboard.admin', compact('stats', 'users', 'courses', 'departments'));
    }

    private function professorDashboard()
    {
        $user = Auth::user();
        
        // Courses taught by the professor
        $courses = Course::where('professor_id', $user->id)
            ->withCount(['studentsEnrolled', 'lessons', 'assignments'])
            ->get();

        // Get recent submissions for grading across all assignments of their courses
        $courseIds = $courses->pluck('id');
        $recentSubmissions = Submission::whereIn('assignment_id', function ($query) use ($courseIds) {
            $query->select('id')->from('assignments')->whereIn('course_id', $courseIds);
        })
        ->with(['assignment', 'user'])
        ->orderBy('submitted_at', 'desc')
        ->take(5)
        ->get();

        return view('dashboard.professor', compact('courses', 'recentSubmissions'));
    }

    private function studentDashboard()
    {
        $user = Auth::user();

        // Enrolled courses with lesson/progress counts
        $courses = Course::whereHas('studentsEnrolled', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['professor', 'lessons', 'assignments'])
        ->get();

        $enrolledCoursesData = [];

        foreach ($courses as $course) {
            $totalLessons = $course->lessons->count();
            
            $completedLessonsCount = LessonProgress::where('user_id', $user->id)
                ->whereIn('lesson_id', $course->lessons->pluck('id'))
                ->whereNotNull('completed_at')
                ->count();

            $progressPercent = $totalLessons > 0 ? round(($completedLessonsCount / $totalLessons) * 100) : 0;

            // Get average grade in this course
            $assignmentIds = $course->assignments->pluck('id');
            $submissions = Submission::where('user_id', $user->id)
                ->whereIn('assignment_id', $assignmentIds)
                ->whereNotNull('grade')
                ->get();

            $totalPointsEarned = $submissions->sum('grade');
            $totalPointsPossible = 0;
            foreach ($submissions as $sub) {
                $totalPointsPossible += $sub->assignment->points;
            }
            $gpa = $totalPointsPossible > 0 ? round(($totalPointsEarned / $totalPointsPossible) * 100, 1) : null;

            $enrolledCoursesData[] = [
                'course' => $course,
                'total_lessons' => $totalLessons,
                'completed_lessons' => $completedLessonsCount,
                'progress' => $progressPercent,
                'gpa' => $gpa,
            ];
        }

        // Get upcoming assignments from enrolled courses
        $courseIds = $courses->pluck('id');
        $upcomingAssignments = Assignment::whereIn('course_id', $courseIds)
            ->where('due_date', '>=', now())
            ->with(['course'])
            ->orderBy('due_date', 'asc')
            ->get();

        // Filter out assignments already submitted by student
        $upcomingAssignments = $upcomingAssignments->filter(function ($assignment) use ($user) {
            return !Submission::where('assignment_id', $assignment->id)->where('user_id', $user->id)->exists();
        });

        return view('dashboard.student', [
            'coursesData' => $enrolledCoursesData,
            'upcomingAssignments' => $upcomingAssignments,
        ]);
    }
}
