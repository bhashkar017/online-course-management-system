@extends('layouts.app')

@section('title', 'Manage Users - EduPortal Admin')

@section('content')
<div class="animate-slide-in">
    <div class="page-header">
        <h1 class="page-title">Manage <span>System Users</span></h1>
        <a href="{{ route('dashboard') }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Back to Admin Dashboard
        </a>
    </div>

    <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 2rem; align-items: start;">
        
        <!-- Column 1: List Users -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 1.5rem;">👥 Registered Users Directory</h3>
            
            <div class="table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>User Details</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div class="author-avatar" style="width: 36px; height: 36px;">
                                            {{ strtoupper(substr($u->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <strong style="color: var(--text-primary); display: block;">{{ $u->name }}</strong>
                                            <span style="font-size: 0.8rem; color: var(--text-muted);">{{ $u->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge role-{{ $u->role }}">{{ $u->role }}</span>
                                </td>
                                <td>{{ $u->created_at->format('Y-m-d') }}</td>
                                <td>
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? All their submissions/enrollments will be removed.')" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="logout-btn" style="color: var(--danger-color);" title="Delete User">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.8rem; color: var(--text-muted); font-style: italic;">Current User</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Column 2: Create User Form -->
        <div class="premium-card">
            <h3 class="card-title" style="margin-bottom: 0.5rem; text-align: center;">👤 Add New User</h3>
            <p style="font-size: 0.85rem; color: var(--text-secondary); text-align: center; margin-bottom: 2rem;">Register academic faculty or student accounts directly into the system</p>
            
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Richard Feynman" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="e.g. feynman@university.edu" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role" class="form-label">System Role</label>
                    <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                        <option value="student">Student</option>
                        <option value="professor">Professor (Faculty)</option>
                        <option value="admin">Administrator</option>
                    </select>
                    @error('role')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Temporary Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; margin-top: 1.5rem;">
                    <span class="material-symbols-outlined">person_add</span> Register Account
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
