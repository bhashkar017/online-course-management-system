@extends('layouts.app')

@section('title', 'Student Dashboard - EduPortal')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Student <span>Dashboard</span></h1>
        <div class="user-badge" style="color: var(--text-secondary); font-size: 0.95rem;">
            Welcome, <strong>{{ auth()->user()->name }}</strong>
        </div>
    </div>

    <!-- Student Stats -->
    <div class="stats-row">
        <div class="stat-widget">
            <div class="stat-icon-wrapper primary">
                <span class="material-symbols-outlined">school</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ count($coursesData) }}</span>
                <span class="stat-label">Enrolled Courses</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper secondary">
                <span class="material-symbols-outlined">menu_book</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">
                    {{ collect($coursesData)->sum('completed_lessons') }}
                </span>
                <span class="stat-label">Lessons Completed</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper accent">
                <span class="material-symbols-outlined">pending_actions</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $upcomingAssignments->count() }}</span>
                <span class="stat-label">Pending Deadlines</span>
            </div>
        </div>
    </div>

    <!-- Student Dashboard Layout Grid -->
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; align-items: start; margin-bottom: 4rem;">
        
        <!-- Column 1: Enrolled Courses & Progress -->
        <div>
            <div class="flex-between mb-2">
                <h3 style="font-size: 1.5rem; font-weight: 800;">📖 Your Active Courses</h3>
                <a href="{{ route('student.courses') }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                    <span class="material-symbols-outlined">explore</span> Explore Catalog
                </a>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                @forelse($coursesData as $c)
                    <div class="premium-card" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem;">
                        <div class="flex-between">
                            <div>
                                <span class="card-subtitle">{{ $c['course']->code }}</span>
                                <h4 class="card-title" style="margin-top: 0.2rem; margin-bottom: 0.2rem;">{{ $c['course']->title }}</h4>
                                <span style="font-size: 0.8rem; color: var(--text-muted);">Instructor: {{ $c['course']->professor->name }}</span>
                            </div>
                            
                            <!-- GPA / Grade Badge if available -->
                            @if($c['gpa'] !== null)
                                <div style="text-align: right;">
                                    <span class="role-badge role-student" style="font-weight: 800; font-size: 0.85rem;">
                                        Avg: {{ $c['gpa'] }}%
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Progress Bar Fill -->
                        <div>
                            <div class="flex-between mb-1" style="font-size: 0.85rem; font-weight: 600;">
                                <span style="color: var(--text-secondary);">Course Progression</span>
                                <span class="progress-percent-text">{{ $c['progress'] }}% Complete</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: {{ $c['progress'] }}%;"></div>
                            </div>
                            <span style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.4rem;">
                                Completed {{ $c['completed_lessons'] }} of {{ $c['total_lessons'] }} modules
                            </span>
                        </div>

                        <div class="card-footer" style="padding-top: 0.8rem; margin-top: 0.5rem; display: flex; justify-content: flex-end;">
                            <a href="{{ route('student.courses.show', $c['course']->id) }}" class="btn-primary" style="padding: 0.45rem 1rem; font-size: 0.85rem; gap: 0.3rem;">
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">school</span> Enter Classroom
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="premium-card text-center" style="padding: 3rem;">
                        <span class="material-symbols-outlined" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;">school</span>
                        <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">You are not enrolled in any courses for this semester yet.</p>
                        <a href="{{ route('student.courses') }}" class="btn-primary">Browse Available Courses</a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Column 2: Upcoming Deadlines Calendar View -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                <span class="material-symbols-outlined" style="color: var(--accent-color);">calendar_month</span> Upcoming Deadlines
            </h3>
            <p style="font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 1.5rem;">Assignments that need your attention and have not been submitted</p>

            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @forelse($upcomingAssignments as $assign)
                    <div style="padding: 1rem; background: rgba(255, 255, 255, 0.02); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); border-left: 3px solid var(--accent-color); display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
                        <div style="flex: 1; min-width: 0;">
                            <strong style="color: var(--text-primary); font-size: 0.9rem; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $assign->title }}
                            </strong>
                            <span style="font-size: 0.8rem; color: var(--text-muted); display: block;">
                                Course: {{ $assign->course->code }} - {{ $assign->course->title }}
                            </span>
                            <span style="font-size: 0.75rem; color: var(--accent-color); font-weight: 700; display: block; margin-top: 0.25rem;">
                                Due: {{ $assign->due_date->format('l, M d - h:i A') }} ({{ $assign->due_date->diffForHumans() }})
                            </span>
                        </div>
                        
                        <a href="{{ route('student.courses.show', $assign->course_id) }}" class="btn-secondary" style="padding: 0.35rem 0.6rem; font-size: 0.75rem; display: flex; align-items: center; justify-content: center; text-align: center; box-shadow: none;">
                            Do Task
                        </a>
                    </div>
                @empty
                    <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                        <span class="material-symbols-outlined" style="font-size: 2rem; margin-bottom: 0.5rem; display: block; color: var(--success-color);">check_circle</span>
                        No upcoming assignments! You're fully caught up.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>
@endsection
