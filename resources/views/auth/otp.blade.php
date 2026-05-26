@extends('layouts.app')

@section('title', 'Verify OTP - EduPortal')

@section('content')
<div class="form-container" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div class="form-card animate-slide-in">
        <h2 class="form-title">Enter OTP Code</h2>
        <p class="form-subtitle">A simulated OTP code has been dispatched to <strong>{{ session('reset_email') }}</strong>. Please check your Gmail.</p>
        
        <form action="{{ route('password.otp') }}" method="POST">
            @csrf
            
            <div class="form-group" style="text-align: center;">
                <label for="otp" class="form-label" style="margin-bottom: 0.8rem;">4-Digit Verification Code</label>
                <input type="text" name="otp" id="otp" class="form-control" placeholder="e.g. 1234" maxlength="4" style="text-align: center; font-size: 1.75rem; letter-spacing: 0.5rem; font-weight: 800; padding: 0.75rem;" required autofocus autocomplete="off">
                @error('otp')
                    <span class="form-error" style="display: block; margin-top: 0.5rem;">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.8rem; margin-top: 1.5rem;">
                <span class="material-symbols-outlined">verified</span> Verify Code
            </button>
        </form>
        
        <div style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.25); border-radius: var(--radius-sm); padding: 0.8rem 1rem; margin-top: 1.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary); font-size: 0.85rem;">
            <span class="material-symbols-outlined" style="color: var(--primary-color);">info</span>
            <span>💡 <strong>Demo Mode Hint:</strong> Use validation code <strong>1234</strong> to bypass the Gmail check.</span>
        </div>
        
        <p class="form-footer-text">
            Didn't receive it? <a href="{{ route('password.request') }}" style="font-weight: 700;">Request New OTP</a>
        </p>
    </div>
</div>
@endsection
