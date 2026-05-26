@extends('layouts.app')

@section('title', 'Manage Course: ' . $course->code . ' - EduPortal')

@section('content')
<div class="animate-slide-in">
    <!-- Course Banner Header -->
    <div class="premium-card mb-3" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(17, 24, 39, 0.9)); padding: 2.5rem; border-color: rgba(99, 102, 241, 0.2);">
        <div class="flex-between" style="align-items: start;">
            <div>
                <span class="role-badge role-professor" style="margin-bottom: 0.75rem; display: inline-block;">{{ $course->department->name }}</span>
                <h1 style="font-size: 2rem; font-weight: 800; line-height: 1.2; margin-bottom: 0.5rem;">{{ $course->code }}: {{ $course->title }}</h1>
                <p style="color: var(--text-secondary); max-width: 800px; font-size: 0.95rem;">{{ $course->description }}</p>
            </div>
            
            <a href="{{ route('professor.courses') }}" class="btn-secondary">
                <span class="material-symbols-outlined">arrow_back</span> Back to Directory
            </a>
        </div>
    </div>

    <!-- Course Builder Panel Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: start; margin-bottom: 3rem;">
        
        <!-- ================= PANEL 1: SYLLABUS BUILDER ================= -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between;">
                <span>📚 Syllabus Builder</span>
                <span class="role-badge role-professor" style="font-size: 0.7rem;">{{ $course->lessons->count() }} Lessons</span>
            </h3>
            
            <!-- List of Lessons -->
            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 2rem; max-height: 350px; overflow-y: auto; padding-right: 0.5rem;">
                @forelse($course->lessons as $lesson)
                    <div style="padding: 0.8rem 1rem; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <span style="font-size: 0.8rem; color: var(--primary-color); font-weight: 800; display: block;">Module {{ $lesson->order }}</span>
                            <strong style="color: var(--text-primary); font-size: 0.9rem;">{{ $lesson->title }}</strong>
                        </div>
                        <span style="font-size: 0.75rem; color: var(--text-muted);">{{ strlen($lesson->content) }} chars</span>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                        No lessons created yet. Use the builder below to add a lesson.
                    </div>
                @endforelse
            </div>

            <!-- Form: Create Lesson -->
            <div style="border-top: 1px solid var(--glass-border); padding-top: 1.5rem;">
                <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem;">➕ Add Lesson / Lecture Module</h4>
                <form action="{{ route('lessons.store', $course->id) }}" method="POST">
                    @csrf
                    
                    <div style="display: grid; grid-template-columns: 4fr 1.2fr; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="lesson_title" class="form-label">Lesson Title</label>
                            <input type="text" name="title" id="lesson_title" class="form-control" placeholder="e.g. Intro to Binary Arithmetic" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="lesson_order" class="form-label">Sort Order</label>
                            <input type="number" name="order" id="lesson_order" class="form-control" value="{{ $course->lessons->count() + 1 }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="lesson_content" class="form-label">Lecture Notes / Rich Content (Supports Markdown)</label>
                        <textarea name="content" id="lesson_content" class="form-control" rows="5" placeholder="# Lecture Title..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="file_path" class="form-label">Optional Slide/PDF Link (Asset File Name)</label>
                        <input type="text" name="file_path" id="file_path" class="form-control" placeholder="e.g. slides/lecture1.pdf">
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                        <span class="material-symbols-outlined">add_box</span> Add Lesson to Syllabus
                    </button>
                </form>
            </div>
        </div>

        <!-- ================= PANEL 2: ASSIGNMENT BUILDER ================= -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1rem; display: flex; align-items: center; justify-content: space-between;">
                <span>📝 Course Assignments</span>
                <span class="role-badge role-professor" style="font-size: 0.7rem;">{{ $course->assignments->count() }} Projects</span>
            </h3>

            <!-- List of Assignments -->
            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 2rem; max-height: 350px; overflow-y: auto; padding-right: 0.5rem;">
                @forelse($course->assignments as $assign)
                    <div style="padding: 0.8rem 1rem; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <strong style="color: var(--text-primary); font-size: 0.9rem; display: block;">{{ $assign->title }}</strong>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">
                                Due: {{ $assign->due_date ? $assign->due_date->format('Y-m-d H:i') : 'No deadline' }}
                            </span>
                        </div>
                        <span class="role-badge role-student" style="font-size: 0.75rem; font-weight: 700;">{{ $assign->points }} Pts</span>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                        No assignments published yet. Use the builder below to add an assignment.
                    </div>
                @endforelse
            </div>

            <!-- Form: Create Assignment -->
            <div style="border-top: 1px solid var(--glass-border); padding-top: 1.5rem;">
                <h4 style="font-size: 1rem; font-weight: 700; margin-bottom: 1rem;">➕ Create New Assignment</h4>
                <form action="{{ route('assignments.store', $course->id) }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="assign_title" class="form-label">Assignment Title</label>
                        <input type="text" name="title" id="assign_title" class="form-control" placeholder="e.g. Midterm Project: Sorting Algorithm Benchmark" required>
                    </div>

                    <div class="form-group">
                        <label for="assign_desc" class="form-label">Instructions / Task Description</label>
                        <textarea name="description" id="assign_desc" class="form-control" rows="4" placeholder="Write instructions, grading rubrics..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="assign_due" class="form-label">Due Date & Time</label>
                            <input type="datetime-local" name="due_date" id="assign_due" class="form-control" required>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="assign_pts" class="form-label">Max Points</label>
                            <input type="number" name="points" id="assign_pts" class="form-control" value="100" min="1" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="width: 100%; justify-content: center;">
                        <span class="material-symbols-outlined">assignment_turned_in</span> Publish Assignment
                    </button>
                </form>
            </div>
        </div>

    </div>

    <!-- Student Progress Tracker & Grading Panel (Full Width) -->
    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 2rem; align-items: start; margin-bottom: 4rem;">
        
        <!-- Column 1: Grading Queue -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="color: var(--secondary-color);">reviews</span> Submission Grading Queue
            </h3>
            
            <div class="table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Assignment</th>
                            <th>Submitted</th>
                            <th>Marks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($submissions as $sub)
                            <tr>
                                <td><strong style="color: var(--text-primary);">{{ $sub->user->name }}</strong></td>
                                <td><span style="font-size: 0.85rem;">{{ $sub->assignment->title }}</span></td>
                                <td><span style="font-size: 0.8rem; color: var(--text-muted);">{{ $sub->submitted_at->diffForHumans() }}</span></td>
                                <td>
                                    @if($sub->grade !== null)
                                        <span class="role-badge role-student" style="font-weight: 700;">{{ $sub->grade }}/{{ $sub->assignment->points }}</span>
                                    @else
                                        <span class="role-badge role-admin" style="font-weight: 800; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">PENDING</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('submissions.show', $sub->id) }}" class="btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; gap: 0.25rem;">
                                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">edit_square</span> Grade
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No assignments have been submitted by students yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Column 2: Student Progress Visualizer -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="color: var(--primary-color);">analytics</span> Enrolled Students Tracker
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                @forelse($course->studentsEnrolled as $student)
                    @php
                        $completedCount = \App\Models\LessonProgress::where('user_id', $student->id)
                            ->whereIn('lesson_id', $course->lessons->pluck('id'))
                            ->whereNotNull('completed_at')
                            ->count();
                        
                        $totalLessons = $course->lessons->count();
                        $percent = $totalLessons > 0 ? round(($completedCount / $totalLessons) * 100) : 0;
                    @endphp
                    
                    <div style="padding: 1rem; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-sm);">
                        <div class="flex-between mb-1">
                            <div>
                                <strong style="color: var(--text-primary); font-size: 0.95rem; display: block;">{{ $student->name }}</strong>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $student->email }}</span>
                            </div>
                            <span class="progress-percent-text">{{ $percent }}% Complete</span>
                        </div>
                        
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" style="width: {{ $percent }}%;"></div>
                        </div>
                        <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.4rem;">
                            Completed {{ $completedCount }} of {{ $totalLessons }} lecture modules
                        </span>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                        No students enrolled in this course yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
