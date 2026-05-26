@extends('layouts.app')

@section('title', 'Register - EduPortal')

@section('content')
<div class="form-container" style="display: flex; align-items: center; justify-content: center; min-height: 80vh;">
    <div class="form-card animate-slide-in" style="max-width: 520px;">
        <h2 class="form-title">Join EduPortal</h2>
        <p class="form-subtitle">Create a secure account to join our academic community</p>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Alan Turing" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. alan@university.edu" value="{{ old('email') }}" required>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="role" class="form-label">I want to register as a</label>
                <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                    <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>🧑‍🎓 Student (Enroll in courses & submit work)</option>
                    <option value="professor" {{ old('role') === 'professor' ? 'selected' : '' }}>🎓 Professor (Build courses & grade students)</option>
                </select>
                @error('role')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                
                <!-- Password Strength Checklist Panel -->
                <div id="password-checklist" style="margin-top: 0.75rem; padding: 0.75rem; background: rgba(0, 0, 0, 0.25); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); display: flex; flex-direction: column; gap: 0.35rem; font-size: 0.75rem;">
                    <p style="font-weight: 700; color: var(--text-secondary); margin-bottom: 0.25rem;">🔒 Password Requirements:</p>
                    <div style="display: flex; align-items: center; gap: 0.4rem; color: var(--text-muted);" id="req-length">
                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">circle</span>
                        <span>At least 8 characters</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; color: var(--text-muted);" id="req-case">
                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">circle</span>
                        <span>Both uppercase and lowercase letters</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; color: var(--text-muted);" id="req-number">
                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">circle</span>
                        <span>At least one number</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.4rem; color: var(--text-muted);" id="req-symbol">
                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">circle</span>
                        <span>At least one symbol (@$!%*?&...)</span>
                    </div>
                </div>
            </div>
            
            <div class="form-group" style="margin-bottom: 2rem;">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" required>
                <span id="confirm-error" class="form-error" style="display: none;">Passwords do not match.</span>
            </div>
            
            <button type="submit" id="submit-btn" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.8rem;">
                <span class="material-symbols-outlined">person_add</span> Create Account
            </button>
        </form>
        
        <p class="form-footer-text">
            Already have an account? <a href="{{ route('login') }}" style="font-weight: 700;">Sign In</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const submitBtn = document.getElementById('submit-btn');
        const confirmError = document.getElementById('confirm-error');

        const reqLength = document.getElementById('req-length');
        const reqCase = document.getElementById('req-case');
        const reqNumber = document.getElementById('req-number');
        const reqSymbol = document.getElementById('req-symbol');

        function updateCriterion(element, satisfied) {
            const icon = element.querySelector('.material-symbols-outlined');
            if (satisfied) {
                icon.textContent = 'check_circle';
                icon.style.color = 'var(--success-color)';
                element.style.color = 'var(--success-color)';
            } else {
                icon.textContent = 'circle';
                icon.style.color = 'var(--text-muted)';
                element.style.color = 'var(--text-muted)';
            }
        }

        function validateForm() {
            const val = passwordInput.value;
            const confirmVal = confirmInput.value;

            const hasLength = val.length >= 8;
            const hasCase = /[a-z]/.test(val) && /[A-Z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            const hasSymbol = /[@$!%*?&'\"#():;<>=?|~`\-_+/\\^\{\}\[\]]/.test(val);

            updateCriterion(reqLength, hasLength);
            updateCriterion(reqCase, hasCase);
            updateCriterion(reqNumber, hasNumber);
            updateCriterion(reqSymbol, hasSymbol);

            const passwordsMatch = val === confirmVal && val !== '';
            
            if (confirmVal !== '') {
                if (passwordsMatch) {
                    confirmError.style.display = 'none';
                    confirmInput.style.borderColor = 'var(--success-color)';
                } else {
                    confirmError.style.display = 'block';
                    confirmInput.style.borderColor = 'var(--danger-color)';
                }
            } else {
                confirmError.style.display = 'none';
                confirmInput.style.borderColor = '';
            }

            const allValid = hasLength && hasCase && hasNumber && hasSymbol && val === confirmVal;
            submitBtn.disabled = !allValid;
            submitBtn.style.opacity = allValid ? '1' : '0.5';
            submitBtn.style.cursor = allValid ? 'pointer' : 'not-allowed';
        }

        passwordInput.addEventListener('input', validateForm);
        confirmInput.addEventListener('input', validateForm);
        
        // Run initial validation state
        validateForm();
    });
</script>
@endsection
