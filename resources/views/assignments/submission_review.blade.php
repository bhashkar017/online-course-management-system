@extends('layouts.app')

@section('title', 'Grade Submission - EduPortal')

@section('content')
<div class="animate-slide-in" style="max-width: 900px; margin: 0 auto;">
    <div class="page-header">
        <h1 class="page-title">Grade <span>Submission</span></h1>
        <a href="{{ route('professor.courses.show', $submission->assignment->course_id) }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Back to Classroom
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 2rem; align-items: start; margin-bottom: 3rem;">
        
        <!-- Column 1: Submission Details -->
        <div class="premium-card">
            <span class="card-subtitle">{{ $submission->assignment->course->code }}: {{ $submission->assignment->course->title }}</span>
            <h2 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 0.5rem;">{{ $submission->assignment->title }}</h2>
            <div style="margin-bottom: 1.5rem; font-size: 0.85rem; color: var(--text-muted);">
                Submitted by: <strong style="color: var(--text-secondary);">{{ $submission->user->name }}</strong> ({{ $submission->user->email }}) <br>
                Time: {{ $submission->submitted_at->format('F d, Y h:i A') }} ({{ $submission->submitted_at->diffForHumans() }})
            </div>

            <!-- Student Content -->
            @if($submission->content)
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">📝 Student Written Notes:</h4>
                <div style="padding: 1rem; background: rgba(0, 0, 0, 0.4); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); color: var(--text-secondary); font-size: 0.95rem; line-height: 1.6; white-space: pre-line; margin-bottom: 1.5rem;">
                    {{ $submission->content }}
                </div>
            @endif

            <!-- Student File Upload Link -->
            @if($submission->file_path)
                <h4 style="font-size: 0.95rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">📁 Submitted File / Attachment:</h4>
                <div style="padding: 1rem; background: rgba(99, 102, 241, 0.05); border: 1px dashed rgba(99, 102, 241, 0.3); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; overflow: hidden;">
                        <span class="material-symbols-outlined" style="color: var(--primary-color);">description</span>
                        <span style="font-size: 0.9rem; color: var(--text-primary); font-weight: 600; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                            {{ basename($submission->file_path) }}
                        </span>
                    </div>
                    <a href="{{ asset($submission->file_path) }}" target="_blank" class="btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; gap: 0.25rem;">
                        <span class="material-symbols-outlined" style="font-size: 1rem;">download</span> Open / Download
                    </a>
                </div>
            @endif
        </div>

        <!-- Column 2: Grading Form -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.5rem;">📊 Evaluation Panel</h3>
            
            <form action="{{ route('submissions.grade', $submission->id) }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="grade" class="form-label">Assign Grade (out of {{ $submission->assignment->points }} points)</label>
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <input type="number" name="grade" id="grade" class="form-control" value="{{ $submission->grade }}" min="0" max="{{ $submission->assignment->points }}" required style="font-size: 1.5rem; font-weight: 800; text-align: center; width: 120px;">
                        <span style="font-size: 1.25rem; color: var(--text-muted); font-weight: 600;">/ {{ $submission->assignment->points }}</span>
                    </div>
                    @error('grade')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="margin-top: 1.5rem;">
                    <label for="feedback" class="form-label">Written Feedback</label>
                    <textarea name="feedback" id="feedback" class="form-control" rows="6" placeholder="Provide notes, suggestions for improvement, or praise for student performance...">{{ $submission->feedback }}</textarea>
                    @error('feedback')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 1.5rem; padding: 0.8rem;">
                    <span class="material-symbols-outlined">save</span> Save Assessment
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
