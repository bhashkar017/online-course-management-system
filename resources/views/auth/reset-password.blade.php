@extends('layouts.app')

@section('title', 'Reset Password - EduPortal')

@section('content')
<div class="form-container" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div class="form-card animate-slide-in" style="max-width: 500px;">
        <h2 class="form-title">Reset Password</h2>
        <p class="form-subtitle">Choose a new ultra-secure password for your account</p>
        
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="password" class="form-label">New Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required autofocus>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                
                <!-- Strength requirements checklist -->
                <div style="margin-top: 1rem; display: flex; flex-direction: column; gap: 0.4rem; font-size: 0.8rem; background: rgba(255,255,255,0.02); border: 1px solid var(--glass-border); padding: 0.8rem 1rem; border-radius: var(--radius-sm);">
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
                <span class="material-symbols-outlined">lock_reset</span> Reset Password
            </button>
        </form>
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
