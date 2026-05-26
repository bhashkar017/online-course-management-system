@extends('layouts.app')

@section('title', 'Sign In - EduPortal')

@section('content')
<div class="form-container" style="display: flex; align-items: center; justify-content: center; min-height: 70vh;">
    <div class="form-card animate-slide-in">
        <h2 class="form-title">Welcome Back</h2>
        <p class="form-subtitle">Enter your credentials to access your academic portal</p>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="e.g. ada@university.edu" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group" style="flex-direction: row; justify-content: space-between; align-items: center; margin-top: 1rem; margin-bottom: 2rem;">
                <label class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" style="font-size: 0.85rem; font-weight: 500;">Forgot Password?</a>
            </div>
            
            <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.8rem;">
                <span class="material-symbols-outlined">login</span> Sign In
            </button>
        </form>
        
        <p class="form-footer-text">
            Don't have an account yet? <a href="{{ route('register') }}" style="font-weight: 700;">Create Account</a>
        </p>
    </div>
</div>
@endsection
