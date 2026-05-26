@extends('layouts.app')

@section('title', 'Faculty Dashboard - EduPortal')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Faculty <span>Dashboard</span></h1>
        <div class="user-badge" style="color: var(--text-secondary); font-size: 0.95rem;">
            Welcome, <strong>{{ auth()->user()->name }}</strong>
        </div>
    </div>

    <!-- Stats widgets for Professor -->
    <div class="stats-row">
        <div class="stat-widget">
            <div class="stat-icon-wrapper primary">
                <span class="material-symbols-outlined">menu_book</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $courses->count() }}</span>
                <span class="stat-label">Active Courses</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper secondary">
                <span class="material-symbols-outlined">group</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $courses->sum('students_enrolled_count') }}</span>
                <span class="stat-label">Total Students</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper accent">
                <span class="material-symbols-outlined">assignment</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $courses->sum('assignments_count') }}</span>
                <span class="stat-label">Assignments Published</span>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Column 1: Courses Taught -->
        <div>
            <div class="flex-between mb-2">
                <h3 style="font-size: 1.5rem; font-weight: 800;">📖 Courses You Teach</h3>
                <a href="{{ route('professor.courses') }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                    <span class="material-symbols-outlined">add_circle</span> Register Course
                </a>
            </div>

            <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-top: 0.5rem;">
                @forelse($courses as $c)
                    <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 250px;">
                        <div>
                            <span class="card-subtitle">{{ $c->code }}</span>
                            <h4 class="card-title">{{ $c->title }}</h4>
                            <p class="card-body-text" style="font-size: 0.85rem; margin-top: 0.5rem;">{{ $c->description }}</p>
                        </div>
                        
                        <div class="card-footer" style="padding-top: 0.8rem; margin-top: 1rem; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; gap: 0.8rem; font-size: 0.8rem; color: var(--text-muted);">
                                <span>📚 {{ $c->lessons_count }} Lessons</span>
                                <span>🧑‍🎓 {{ $c->students_enrolled_count }} Students</span>
                            </div>
                            <a href="{{ route('professor.courses.show', $c->id) }}" class="btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.8rem; gap: 0.25rem;">
                                <span class="material-symbols-outlined" style="font-size: 1rem;">construction</span> Build
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="premium-card text-center" style="grid-column: 1 / -1; padding: 3rem;">
                        <span class="material-symbols-outlined" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;">menu_book</span>
                        <p style="color: var(--text-secondary);">You haven't registered any courses to teach yet.</p>
                        <a href="{{ route('professor.courses') }}" class="btn-primary mt-2">Create a Course</a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Column 2: Grading Center / Recent Submissions -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="color: var(--warning-color);">grade</span> Grading Center
            </h3>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">Recent submissions from enrolled students awaiting grading or review</p>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($recentSubmissions as $sub)
                    <div style="padding: 1rem; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
                        <div style="flex: 1; min-width: 0;">
                            <strong style="color: var(--text-primary); font-size: 0.9rem; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $sub->user->name }}
                            </strong>
                            <span style="font-size: 0.8rem; color: var(--text-muted); display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $sub->assignment->title }} ({{ $sub->assignment->course->code }})
                            </span>
                            <span style="font-size: 0.75rem; color: var(--text-secondary); display: block; margin-top: 0.25rem;">
                                Submitted: {{ $sub->submitted_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        <div>
                            @if($sub->grade !== null)
                                <span class="role-badge role-student" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                    {{ $sub->grade }}/{{ $sub->assignment->points }}
                                </span>
                                <a href="{{ route('submissions.show', $sub->id) }}" class="btn-secondary" style="padding: 0.3rem 0.5rem; font-size: 0.75rem; margin-top: 0.4rem; display: block; text-align: center;">
                                    Edit
                                </a>
                            @else
                                <span class="role-badge role-admin" style="padding: 0.25rem 0.5rem; font-size: 0.75rem; font-weight: 800; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    PENDING
                                </span>
                                <a href="{{ route('submissions.show', $sub->id) }}" class="btn-primary" style="padding: 0.3rem 0.5rem; font-size: 0.75rem; margin-top: 0.4rem; display: block; text-align: center; box-shadow: none;">
                                    Grade
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                        <span class="material-symbols-outlined" style="font-size: 2rem; margin-bottom: 0.5rem; display: block;">assignment_turned_in</span>
                        No recent student submissions to display.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
