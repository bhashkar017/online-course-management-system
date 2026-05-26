@extends('layouts.app')

@section('title', $course->code . ': ' . $course->title . ' - classroom')

@section('content')
<div class="animate-slide-in">
    <!-- Header Banner -->
    <div class="premium-card mb-3" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(17, 24, 39, 0.8)); padding: 2rem; border-color: rgba(99, 102, 241, 0.2);">
        <div class="flex-between">
            <div>
                <span class="role-badge role-student" style="margin-bottom: 0.5rem; display: inline-block;">🧑‍🎓 Classroom Portal</span>
                <h1 style="font-size: 1.85rem; font-weight: 800; margin-bottom: 0.25rem;">{{ $course->code }}: {{ $course->title }}</h1>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Course Director: <strong>{{ $course->professor->name }}</strong> ({{ $course->professor->email }})</p>
            </div>
            <a href="{{ route('student.courses') }}" class="btn-secondary">
                <span class="material-symbols-outlined">arrow_back</span> Course Directory
            </a>
        </div>
    </div>

    <!-- Dual Column Classroom Layout -->
    <div class="classroom-container">
        
        <!-- Sidebar Navigation Tree -->
        <aside class="classroom-sidebar">
            <h4 class="sidebar-section-title">📚 Course Modules</h4>
            <ul class="lesson-list">
                @forelse($course->lessons as $les)
                    @php
                        $isCompleted = in_array($les->id, $completedLessonIds);
                    @endphp
                    <li>
                        <a href="?lesson={{ $les->id }}" class="lesson-item-btn {{ $activeLesson && $activeLesson->id === $les->id ? 'active' : '' }}">
                            <span style="display: flex; align-items: center; gap: 0.5rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 80%;">
                                @if($isCompleted)
                                    <span class="material-symbols-outlined lesson-completed-icon" style="font-size: 1.1rem; font-weight: bold;">check_circle</span>
                                @else
                                    <span class="material-symbols-outlined lesson-pending-icon" style="font-size: 1.1rem;">circle</span>
                                @endif
                                <span>{{ $les->title }}</span>
                            </span>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">M{{ $les->order }}</span>
                        </a>
                    </li>
                @empty
                    <li class="text-center" style="color: var(--text-muted); font-size: 0.85rem; padding: 1rem;">No lectures uploaded yet.</li>
                @endforelse
            </ul>
        </aside>

        <!-- Main Content Area -->
        <div style="display: flex; flex-direction: column; gap: 2rem;">
            
            <!-- Classroom Lecture Card -->
            <article class="classroom-content">
                @if($activeLesson)
                    <div class="flex-between mb-3" style="border-bottom: 1px solid var(--glass-border); padding-bottom: 1rem;">
                        <div>
                            <span style="font-size: 0.85rem; color: var(--primary-color); font-weight: 800; text-transform: uppercase;">Module {{ $activeLesson->order }} of {{ $course->lessons->count() }}</span>
                            <h2 style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary); margin-top: 0.25rem;">{{ $activeLesson->title }}</h2>
                        </div>
                        
                        <!-- Toggle Complete Form -->
                        <form action="{{ route('lessons.complete', $activeLesson->id) }}" method="POST">
                            @csrf
                            @if(in_array($activeLesson->id, $completedLessonIds))
                                <button type="submit" class="btn-secondary" style="border-color: var(--success-color); color: var(--success-color) !important; background: rgba(16, 185, 129, 0.05); gap: 0.3rem;">
                                    <span class="material-symbols-outlined" style="font-weight: bold;">check</span> Completed
                                </button>
                            @else
                                <button type="submit" class="btn-secondary" style="gap: 0.3rem;">
                                    <span class="material-symbols-outlined">radio_button_unchecked</span> Mark Completed
                                </button>
                            @endif
                        </form>
                    </div>

                    <!-- Lecture Content -->
                    <div class="lesson-rich-content">
                        <!-- We simple render line-breaks or format basic title sizes, but using simple nl2br is portable enough -->
                        {!! nl2br(e($activeLesson->content)) !!}
                    </div>

                    <!-- Slide/Material Attachments -->
                    @if($activeLesson->file_path)
                        <div style="margin-top: 2.5rem; padding: 1.25rem; background: rgba(99, 102, 241, 0.04); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <span class="material-symbols-outlined" style="font-size: 2rem; color: var(--primary-color);">article</span>
                                <div>
                                    <strong style="color: var(--text-primary); font-size: 0.95rem; display: block;">Slide Deck / Lecture Reference</strong>
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">{{ basename($activeLesson->file_path) }}</span>
                                </div>
                            </div>
                            <a href="#" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;" onclick="alert('Demo File Download: File download simulation activated!')">
                                <span class="material-symbols-outlined">download</span> Download Materials
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center" style="padding: 4rem 1rem; color: var(--text-secondary);">
                        <span class="material-symbols-outlined" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;">import_contacts</span>
                        <h3>No lectures are currently scheduled.</h3>
                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.5rem;">The professor has not added any lecture materials to this course yet.</p>
                    </div>
                @endif
            </article>

            <!-- Assignments Submission & Review Cards -->
            <section class="classroom-content">
                <h3 style="font-size: 1.5rem; font-weight: 800; margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.5rem;">📝 Active Homework & Projects</h3>
                
                <div style="display: flex; flex-direction: column; gap: 2rem;">
                    @forelse($course->assignments as $assign)
                        @php
                            $sub = $submissions->get($assign->id);
                        @endphp
                        
                        <div style="padding: 1.5rem; background: rgba(255, 255, 255, 0.015); border: 1px solid var(--glass-border); border-radius: var(--radius-sm);">
                            <div class="flex-between mb-2">
                                <div>
                                    <strong style="color: var(--text-primary); font-size: 1.1rem; display: block;">{{ $assign->title }}</strong>
                                    <span style="font-size: 0.8rem; color: var(--accent-color); font-weight: 700;">
                                        Deadline: {{ $assign->due_date ? $assign->due_date->format('l, M d - h:i A') : 'No deadline' }}
                                    </span>
                                </div>
                                
                                <span class="role-badge role-student" style="font-size: 0.8rem; padding: 0.3rem 0.6rem; font-weight: 800;">
                                    Max: {{ $assign->points }} Pts
                                </span>
                            </div>

                            <p style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1.5rem; line-height: 1.5; white-space: pre-line;">
                                {{ $assign->description }}
                            </p>

                            <!-- Submission Form or Status -->
                            <div style="border-top: 1px dashed var(--glass-border); padding-top: 1.5rem; margin-top: 1.5rem;">
                                @if(!$sub)
                                    <!-- Create Submission -->
                                    <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.3rem;">
                                        <span class="material-symbols-outlined" style="color: var(--primary-color);">upload_file</span> Submit Your Assignment
                                    </h4>
                                    
                                    <form action="{{ route('assignments.submit', $assign->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="content_{{ $assign->id }}" class="form-label">Written Notes / Submission Text (Optional)</label>
                                            <textarea name="content" id="content_{{ $assign->id }}" class="form-control" rows="3" placeholder="Provide online text answer or comments..."></textarea>
                                        </div>

                                        <div class="form-group" style="margin-bottom: 1.5rem;">
                                            <label for="file_upload_{{ $assign->id }}" class="form-label">Attach File Upload (PDF, Word, Zip, Text, Max 10MB)</label>
                                            <input type="file" name="file_upload" id="file_upload_{{ $assign->id }}" class="form-control" style="background: rgba(0, 0, 0, 0.2); border: 1px dashed var(--glass-border); padding: 1rem; cursor: pointer; width: 100%;">
                                        </div>

                                        <button type="submit" class="btn-primary" style="padding: 0.6rem 1.25rem;">
                                            <span class="material-symbols-outlined">send</span> Upload Submission
                                        </button>
                                    </form>
                                @else
                                    <!-- Submitted Metadata -->
                                    <div class="flex-between mb-2">
                                        <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--success-color);">
                                            <span class="material-symbols-outlined" style="font-weight: bold;">task_alt</span>
                                            <strong style="font-size: 0.95rem;">Successfully Submitted</strong>
                                        </div>
                                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                                            Submitted: {{ $sub->submitted_at->diffForHumans() }}
                                        </span>
                                    </div>

                                    @if($sub->content)
                                        <div style="font-size: 0.85rem; color: var(--text-muted); background: rgba(0,0,0,0.2); padding: 0.75rem; border-radius: var(--radius-sm); margin-bottom: 1rem;">
                                            <strong>Your text notes:</strong> <br>
                                            {{ $sub->content }}
                                        </div>
                                    @endif

                                    <!-- Grade & Feedback review -->
                                    @if($sub->grade !== null)
                                        <div style="padding: 1rem; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: var(--radius-sm); margin-top: 1rem;">
                                            <div class="flex-between mb-1">
                                                <strong style="color: var(--success-color); font-size: 0.95rem;">Grade Awarded:</strong>
                                                <span class="role-badge role-student" style="font-size: 0.85rem; font-weight: 800; padding: 0.25rem 0.6rem;">
                                                    {{ $sub->grade }} / {{ $assign->points }} points
                                                </span>
                                            </div>
                                            @if($sub->feedback)
                                                <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 0.5rem;">
                                                    <strong>Professor Feedback:</strong> <br>
                                                    <span style="font-style: italic;">"{{ $sub->feedback }}"</span>
                                                </p>
                                            @endif
                                        </div>
                                    @else
                                        <div style="padding: 1rem; background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.2); border-radius: var(--radius-sm); margin-top: 1rem; color: var(--warning-color); font-size: 0.85rem; font-weight: 600; display: flex; align-items: center; gap: 0.4rem;">
                                            <span class="material-symbols-outlined" style="font-size: 1.15rem;">hourglass_empty</span>
                                            Awaiting grading and review from Dr. {{ $course->professor->name }}
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                            No homework or assignments scheduled for this course.
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Discussions & Collaboration Forum -->
            <section class="classroom-content">
                <h3 class="discussion-title">💬 Classroom Discussions</h3>
                
                <!-- Form to Add Discussion -->
                <div class="discussion-form-wrapper">
                    <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.75rem;">Create New Topic / Ask a Question</h4>
                    <form action="{{ route('discussion.store', ['course' => $course->id, 'lesson' => $activeLesson ? $activeLesson->id : '']) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <textarea name="message" class="form-control" rows="3" placeholder="What is on your mind? Share topics or clarify questions..." required></textarea>
                            @error('message')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary" style="margin-top: 0.5rem; padding: 0.5rem 1rem; font-size: 0.85rem;">
                            <span class="material-symbols-outlined">send</span> Post Message
                        </button>
                    </form>
                </div>

                <!-- Discussion Thread List -->
                <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                    @forelse($discussions as $disc)
                        <div class="discussion-thread-card">
                            <div class="thread-header">
                                <div class="thread-author">
                                    <div class="author-avatar">
                                        {{ strtoupper(substr($disc->user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <span class="author-name">{{ $disc->user->name }}</span>
                                        <span class="role-badge role-{{ $disc->user->role }}" style="font-size: 0.65rem; margin-left: 0.4rem; padding: 0.1rem 0.4rem;">
                                            {{ $disc->user->role }}
                                        </span>
                                    </div>
                                </div>
                                <span class="thread-date">{{ $disc->created_at->diffForHumans() }}</span>
                            </div>

                            <p class="thread-message">{{ $disc->message }}</p>

                            <!-- Replies list -->
                            <div class="thread-replies">
                                @foreach($disc->replies as $reply)
                                    <div class="reply-card">
                                        <div class="thread-header" style="margin-bottom: 0.4rem;">
                                            <div class="thread-author">
                                                <div class="author-avatar" style="width: 24px; height: 24px; font-size: 0.75rem;">
                                                    {{ strtoupper(substr($reply->user->name, 0, 2)) }}
                                                </div>
                                                <div>
                                                    <span class="author-name" style="font-size: 0.85rem;">{{ $reply->user->name }}</span>
                                                    <span class="role-badge role-{{ $reply->user->role }}" style="font-size: 0.6rem; margin-left: 0.3rem; padding: 0.05rem 0.3rem;">
                                                        {{ $reply->user->role }}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="thread-date" style="font-size: 0.75rem;">{{ $reply->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="thread-message" style="font-size: 0.85rem; color: var(--text-secondary);">{{ $reply->message }}</p>
                                    </div>
                                @endforeach

                                <!-- Reply Form -->
                                <form action="{{ route('discussion.store', ['course' => $course->id, 'lesson' => $activeLesson ? $activeLesson->id : '']) }}" method="POST" class="reply-form-inline">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $disc->id }}">
                                    <div style="display: flex; gap: 0.5rem;">
                                        <input type="text" name="message" class="form-control" placeholder="Write a response..." required style="flex: 1; padding: 0.4rem 0.8rem; font-size: 0.85rem; border-radius: var(--radius-sm);">
                                        <button type="submit" class="btn-secondary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                                            Reply
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div style="padding: 2rem; text-align: center; color: var(--text-muted); border: 1px dashed var(--glass-border); border-radius: var(--radius-sm);">
                            No classroom discussions have started yet. Feel free to ask a question!
                        </div>
                    @endforelse
                </div>
            </section>

        </div>

    </div>
</div>
@endsection
