<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function users()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users', compact('users'));
    }

    public function createUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', 'string', 'in:student,professor,admin'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'User ' . $request->name . ' created successfully!');
    }

    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User ' . $userName . ' deleted successfully.');
    }

    public function courses()
    {
        $courses = Course::with(['department', 'professor'])->orderBy('code')->get();
        $departments = Department::orderBy('name')->get();
        $professors = User::where('role', 'professor')->orderBy('name')->get();

        return view('admin.courses', compact('courses', 'departments', 'professors'));
    }

    public function createCourse(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:courses'],
            'description' => ['nullable', 'string'],
            'department_id' => ['required', 'exists:departments,id'],
            'professor_id' => ['nullable', 'exists:users,id'],
        ]);

        Course::create($request->all());

        return redirect()->route('admin.courses')
            ->with('success', 'Course ' . $request->code . ' created successfully!');
    }

    public function deleteCourse(Course $course)
    {
        $courseCode = $course->code;
        $course->delete();

        return redirect()->route('admin.courses')
            ->with('success', 'Course ' . $courseCode . ' deleted successfully.');
    }
}
