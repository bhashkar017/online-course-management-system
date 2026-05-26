@extends('layouts.app')

@section('title', 'Explore Courses - EduPortal')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Explore <span>University Courses</span></h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Back to Dashboard
        </a>
    </div>

    <!-- Section 1: Enrolled Courses -->
    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1rem;">📖 Courses You Are Enrolled In</h3>
    <div class="dashboard-grid" style="margin-bottom: 3rem; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        @forelse($enrolledCourses as $course)
            <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 220px;">
                <div>
                    <span class="card-subtitle">{{ $course->code }} • {{ $course->department->code }}</span>
                    <h4 class="card-title">{{ $course->title }}</h4>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Instructor: <strong>{{ $course->professor->name }}</strong></p>
                </div>
                <div class="card-footer" style="padding-top: 0.8rem; margin-top: auto; display: flex; justify-content: flex-end;">
                    <a href="{{ route('student.courses.show', $course->id) }}" class="btn-primary" style="padding: 0.45rem 1rem; font-size: 0.85rem; gap: 0.3rem;">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">school</span> Enter Classroom
                    </a>
                </div>
            </div>
        @empty
            <div class="premium-card text-center" style="grid-column: 1 / -1; padding: 2.5rem;">
                <p style="color: var(--text-secondary);">You haven't enrolled in any courses yet. Browse the catalog below to start your learning journey!</p>
            </div>
        @endforelse
    </div>

    <!-- Section 2: Available Courses to Enroll -->
    <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1rem;">🎓 Available Course Catalog</h3>
    <div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        @forelse($availableCourses as $course)
            <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 250px;">
                <div>
                    <div class="flex-between">
                        <span class="card-subtitle">{{ $course->code }} • {{ $course->department->name }}</span>
                        @if($course->price > 0)
                            <span class="role-badge role-professor" style="font-size: 0.75rem; font-weight: bold; background: rgba(14, 165, 233, 0.1); color: #0ea5e9; border: 1px solid rgba(14, 165, 233, 0.2);">${{ number_format($course->price, 0) }}</span>
                        @else
                            <span class="role-badge role-student" style="font-size: 0.75rem; font-weight: bold;">FREE</span>
                        @endif
                    </div>
                    <h4 class="card-title" style="margin-top: 0.25rem;">{{ $course->title }}</h4>
                    <p class="card-body-text" style="font-size: 0.85rem; margin-top: 0.5rem; margin-bottom: 0.5rem;">{{ $course->description }}</p>
                    <p style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 1rem;">Instructor: <strong>{{ $course->professor->name ?? 'Unassigned' }}</strong></p>
                </div>
                <div class="card-footer" style="padding-top: 0.8rem; margin-top: auto; display: flex; justify-content: flex-end;">
                    @if($course->professor)
                        @if($course->price > 0)
                            <a href="{{ route('student.checkout', $course->id) }}" class="btn-primary" style="padding: 0.45rem 1rem; font-size: 0.85rem; gap: 0.3rem;">
                                <span class="material-symbols-outlined" style="font-size: 1.1rem;">shopping_cart</span> Buy Now (${{ number_format($course->price, 0) }})
                            </a>
                        @else
                            <form action="{{ route('courses.enroll', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary" style="padding: 0.45rem 1rem; font-size: 0.85rem; gap: 0.3rem;">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem;">person_add</span> Enroll Free
                                </button>
                            </form>
                        @endif
                    @else
                        <button class="btn-secondary" disabled style="padding: 0.45rem 1rem; font-size: 0.85rem; cursor: not-allowed; opacity: 0.6;">
                            Registration Closed
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="premium-card text-center" style="grid-column: 1 / -1; padding: 2.5rem;">
                <p style="color: var(--text-secondary);">No other courses are available for registration at this time.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
