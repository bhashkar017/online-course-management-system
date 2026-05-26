@extends('layouts.app')

@section('title', 'Teach Courses Directory - EduPortal')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Teach <span>Courses</span></h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Back to Dashboard
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1.3fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Column 1: Courses Catalog directed by professor -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem;">📖 Directed Course Catalog</h3>
            
            <div class="table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>Code / Title</th>
                            <th>Class Size</th>
                            <th>Modules</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $c)
                            <tr>
                                <td>
                                    <strong style="color: var(--primary-color); display: block;">{{ $c->code }}</strong>
                                    <span style="color: var(--text-primary); font-weight: 600;">{{ $c->title }}</span>
                                </td>
                                <td>
                                    <span class="role-badge role-student" style="font-weight: 700;">🧑‍🎓 {{ $c->students_enrolled_count }} Students</span>
                                </td>
                                <td>
                                    <span class="role-badge role-professor" style="font-weight: 700;">📚 {{ $c->lessons_count }} Lessons</span>
                                </td>
                                <td>
                                    <a href="{{ route('professor.courses.show', $c->id) }}" class="btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">You are not directing any courses yet. Use the form to register one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Column 2: Create Course Form (For professors to create) -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 0.5rem; text-align: center;">📚 Establish New Class</h3>
            <p style="font-size: 0.85rem; color: var(--text-secondary); text-align: center; margin-bottom: 2rem;">Register a new course under your faculty profile</p>
            
            <form action="{{ route('professor.courses.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="code" class="form-label">Course Code</label>
                    <input type="text" name="code" id="code" class="form-control" placeholder="e.g. CS303" required>
                    @error('code')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Course Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Distributed Computing Systems" required>
                    @error('title')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Course Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Syllabus, topics, prerequisites..."></textarea>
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

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 1.5rem;">
                    <span class="material-symbols-outlined">library_add</span> Register Course
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
