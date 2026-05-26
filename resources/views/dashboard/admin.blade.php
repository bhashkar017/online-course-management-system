@extends('layouts.app')

@section('title', 'Admin Dashboard - EduPortal')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">System <span>Administration</span></h1>
        <div class="user-badge" style="color: var(--text-secondary); font-size: 0.95rem;">
            Academic System Manager
        </div>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-widget">
            <div class="stat-icon-wrapper primary">
                <span class="material-symbols-outlined">domain</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $stats['departments'] }}</span>
                <span class="stat-label">Departments</span>
            </div>
        </div>
        
        <div class="stat-widget">
            <div class="stat-icon-wrapper secondary">
                <span class="material-symbols-outlined">menu_book</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $stats['courses'] }}</span>
                <span class="stat-label">Courses</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper secondary" style="background: rgba(14, 165, 233, 0.15); color: #0ea5e9;">
                <span class="material-symbols-outlined">school</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $stats['professors'] }}</span>
                <span class="stat-label">Faculty</span>
            </div>
        </div>

        <div class="stat-widget">
            <div class="stat-icon-wrapper accent">
                <span class="material-symbols-outlined">group</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">{{ $stats['students'] }}</span>
                <span class="stat-label">Students</span>
            </div>
        </div>
    </div>

    <!-- Two Column Admin Panel -->
    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Column 1: Quick Actions & Management Links -->
        <div>
            <div class="premium-card mb-3">
                <h3 class="card-title" style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1.5rem;">
                    <span class="material-symbols-outlined" style="color: var(--primary-color);">admin_panel_settings</span> Global Controls
                </h3>
                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                    <a href="{{ route('admin.users') }}" class="btn-primary">
                        <span class="material-symbols-outlined">group</span> Manage System Users
                    </a>
                    <a href="{{ route('admin.courses') }}" class="btn-secondary">
                        <span class="material-symbols-outlined">settings_suggest</span> Manage Course Syllabus
                    </a>
                </div>
            </div>

            <div class="premium-card">
                <h3 class="card-title" style="margin-bottom: 1.5rem;">🏢 Academic Departments</h3>
                <div class="table-wrapper">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Department Name</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $dept)
                                <tr>
                                    <td><strong style="color: var(--secondary-color);">{{ $dept->code }}</strong></td>
                                    <td>{{ $dept->name }}</td>
                                    <td>{{ $dept->created_at->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No departments created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Column 2: System Logs / Setup Guidelines -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1rem;">🔧 University Setup Checklist</h3>
            <p style="color: var(--text-secondary); font-size: 0.95rem; margin-bottom: 1.5rem;">Follow these steps to establish course workflows for the semester:</p>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-radius: var(--radius-sm); border-left: 3px solid var(--success-color);">
                    <span class="material-symbols-outlined" style="color: var(--success-color);">check_circle</span>
                    <div>
                        <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.2rem;">1. Establish Departments</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Create primary administrative fields (e.g. CS, EE) to organize syllabi.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-radius: var(--radius-sm); border-left: 3px solid var(--success-color);">
                    <span class="material-symbols-outlined" style="color: var(--success-color);">check_circle</span>
                    <div>
                        <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.2rem;">2. Register Faculty Accounts</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Ensure professors are registered under their academic credentials to build courses.</p>
                    </div>
                </div>

                <div style="display: flex; gap: 1rem; padding: 1rem; background: rgba(255, 255, 255, 0.02); border-radius: var(--radius-sm); border-left: 3px solid var(--primary-color);">
                    <span class="material-symbols-outlined" style="color: var(--primary-color);">school</span>
                    <div>
                        <h4 style="font-size: 0.95rem; font-weight: 700; margin-bottom: 0.2rem;">3. Map Syllabus & Syllabus Assignment</h4>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">Create new courses and assign appropriate faculty members as Course Directors.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
