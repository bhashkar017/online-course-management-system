<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'University Course Management System')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Material Icons (Optional, for clean UI indicators) -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    <!-- Bespoke Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('styles')
</head>
<body>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('eduportal-theme') || 'midnight';
            document.body.className = 'theme-' + savedTheme;
        })();
    </script>
    <!-- Top Progress Bar (Simulated or micro-animation) -->
    <div class="top-nav-decor"></div>

    <nav class="main-navbar">
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="nav-brand">
                <span class="brand-icon">🎓</span>
                <span class="brand-text">EduPortal</span>
            </a>
            
            <div class="nav-links">
                <!-- Theme Switcher Capsule Pill -->
                <div class="theme-switcher-pill" style="display: flex; align-items: center; gap: 0.3rem; background: rgba(255, 255, 255, 0.04); border: 1px solid var(--glass-border); padding: 0.25rem 0.4rem; border-radius: 50px; margin-right: 0.5rem;">
                    <button class="theme-switcher-btn" data-theme="midnight" title="Midnight Abyss (Dark)" style="width: 26px; height: 26px; border-radius: 50%; border: none; background: #0b0f19; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #6366f1; transition: all 0.3s ease; opacity: 0.65;">
                        <span class="material-symbols-outlined" style="font-size: 1rem; font-weight: bold;">dark_mode</span>
                    </button>
                    <button class="theme-switcher-btn" data-theme="aurora" title="Aurora Frost (Light)" style="width: 26px; height: 26px; border-radius: 50%; border: none; background: #ffffff; border: 1px solid #ddd; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #4f46e5; transition: all 0.3s ease; opacity: 0.65;">
                        <span class="material-symbols-outlined" style="font-size: 1rem; font-weight: bold;">light_mode</span>
                    </button>
                    <button class="theme-switcher-btn" data-theme="emerald" title="Emerald Forest (Green)" style="width: 26px; height: 26px; border-radius: 50%; border: none; background: #060d0a; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #10b981; transition: all 0.3s ease; opacity: 0.65;">
                        <span class="material-symbols-outlined" style="font-size: 1rem; font-weight: bold;">park</span>
                    </button>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="nav-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                        <span class="material-symbols-outlined">dashboard</span> Dashboard
                    </a>
                    
                    @if(auth()->user()->isStudent())
                        <a href="{{ route('student.courses') }}" class="nav-item {{ Request::is('student/courses*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">school</span> My Courses
                        </a>
                    @elseif(auth()->user()->isProfessor())
                        <a href="{{ route('professor.courses') }}" class="nav-item {{ Request::is('professor/courses*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">menu_book</span> Teach Courses
                        </a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users') }}" class="nav-item {{ Request::is('admin/users*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">group</span> Manage Users
                        </a>
                        <a href="{{ route('admin.courses') }}" class="nav-item {{ Request::is('admin/courses*') ? 'active' : '' }}">
                            <span class="material-symbols-outlined">settings</span> Manage Courses
                        </a>
                    @endif
                    
                    <div class="user-profile-badge">
                        <span class="role-badge role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        
                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn" title="Sign Out">
                                <span class="material-symbols-outlined">logout</span>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-btn-secondary">Sign In</a>
                    <a href="{{ route('register') }}" class="nav-btn-primary">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <main class="main-content">
        @if(session('success'))
            <div class="toast-alert success-toast animate-slide-in">
                <span class="material-symbols-outlined toast-icon">check_circle</span>
                <div class="toast-body">
                    <p class="toast-message">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="toast-close">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="toast-alert error-toast animate-slide-in">
                <span class="material-symbols-outlined toast-icon">warning</span>
                <div class="toast-body">
                    <p class="toast-message">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="toast-close">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="main-footer">
        <div class="footer-container">
            <p>&copy; {{ date('Y') }} EduPortal University Course Management System. Crafted for visual excellence.</p>
        </div>
    </footer>

    @yield('scripts')
    
    <script>
        // Auto-dismiss toasts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.toast-alert');
            toasts.forEach(toast => {
                setTimeout(() => {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-20px)';
                    toast.style.transition = 'all 0.5s ease';
                    setTimeout(() => toast.remove(), 500);
                }, 5000);
            });

            // Theme Switcher Javascript Logic
            const themeBtns = document.querySelectorAll('.theme-switcher-btn');
            const savedTheme = localStorage.getItem('eduportal-theme') || 'midnight';

            // Highlighting active theme button
            themeBtns.forEach(btn => {
                if (btn.getAttribute('data-theme') === savedTheme) {
                    btn.style.opacity = '1';
                    btn.style.boxShadow = '0 0 8px rgba(99, 102, 241, 0.4)';
                    btn.style.transform = 'scale(1.1)';
                }
                
                btn.addEventListener('click', function() {
                    const theme = this.getAttribute('data-theme');
                    document.body.className = 'theme-' + theme;
                    localStorage.setItem('eduportal-theme', theme);

                    // Reset all button indicators
                    themeBtns.forEach(b => {
                        b.style.opacity = '0.65';
                        b.style.boxShadow = 'none';
                        b.style.transform = 'none';
                    });

                    // Highlight selected button
                    this.style.opacity = '1';
                    this.style.boxShadow = '0 0 8px rgba(99, 102, 241, 0.4)';
                    this.style.transform = 'scale(1.1)';
                });
            });
        });
    </script>
</body>
</html>
