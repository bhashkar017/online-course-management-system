@extends('layouts.app')

@section('title', 'Manage Courses - EduPortal Admin')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Manage <span>Course Syllabus</span></h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Back to Admin Dashboard
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Column 1: Courses Catalog -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem;">📖 Active Courses Catalog</h3>
            
            <div class="table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Code / Title</th>
                            <th>Dept</th>
                            <th>Instructor</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $c)
                            <tr>
                                <td>
                                    <strong style="color: var(--primary-color); font-size: 1.05rem; display: block;">{{ $c->code }}</strong>
                                    <span style="color: var(--text-primary); font-weight: 600;">{{ $c->title }}</span>
                                </td>
                                <td>
                                    <span class="role-badge role-student" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-color); border: 1px solid rgba(99, 102, 241, 0.2);">{{ $c->department->code }}</span>
                                </td>
                                <td>
                                    @if($c->professor)
                                        <div style="font-size: 0.9rem; font-weight: 600; color: var(--text-secondary);">
                                            {{ $c->professor->name }}
                                        </div>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.courses.delete', $c->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this course? All lessons, assignments, enrollments, and submissions will be permanently deleted.')" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="logout-btn" style="color: var(--danger-color);" title="Delete Course">
                                            <span class="material-symbols-outlined">delete</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No courses created in the catalog yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Column 2: Create Course Form -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 0.5rem; text-align: center;">📚 Add New Course</h3>
            <p style="font-size: 0.85rem; color: var(--text-secondary); text-align: center; margin-bottom: 2rem;">Establish dynamic courses and assign Course Directors</p>
            
            <form action="{{ route('admin.courses.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="code" class="form-label">Course Code</label>
                    <input type="text" name="code" id="code" class="form-control" placeholder="e.g. CS102" required>
                    @error('code')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Course Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Introduction to Database Systems" required>
                    @error('title')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Course Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Syllabus, topics, duration..."></textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="department_id" class="form-label">Academic Department</label>
                    <select name="department_id" id="department_id" class="form-control" required style="cursor: pointer;">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->code }} - {{ $dept->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="professor_id" class="form-label">Assign Faculty Member (Course Director)</label>
                    <select name="professor_id" id="professor_id" class="form-control" style="cursor: pointer;">
                        <option value="">-- Keep Unassigned --</option>
                        @foreach($professors as $prof)
                            <option value="{{ $prof->id }}">{{ $prof->name }}</option>
                        @endforeach
                    </select>
                    @error('professor_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 1.5rem;">
                    <span class="material-symbols-outlined">library_add</span> Register Course
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
