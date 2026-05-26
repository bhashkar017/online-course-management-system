@extends('layouts.app')

@section('title', 'Forgot Password - EduPortal')

@section('content')
<div class="form-container" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div class="form-card animate-slide-in">
        <h2 class="form-title">Forgot Password</h2>
        <p class="form-subtitle">Enter your registered email address to receive a simulated Gmail OTP verification code</p>
        
        <form action="{{ route('password.request') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. student@university.edu" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.8rem; margin-top: 1rem;">
                <span class="material-symbols-outlined">send</span> Send OTP Code
            </button>
        </form>
        
        <p class="form-footer-text">
            Remembered your password? <a href="{{ route('login') }}" style="font-weight: 700;">Sign In</a>
        </p>
    </div>
</div>
@endsection
