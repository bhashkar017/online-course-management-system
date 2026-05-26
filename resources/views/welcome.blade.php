@extends('layouts.app')

@section('title', 'Welcome to EduPortal - Online Course Management System')

@section('styles')
<!-- Signature & Developer Corner Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Mrs+Saint+Delafield&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
<style>
    .developer-corner-section {
        margin: 5rem auto;
        padding: 4rem 2rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-lg);
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(12px);
        box-shadow: var(--shadow-md);
    }
    
    .developer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 3rem;
        margin-top: 3.5rem;
    }
    
    .developer-card {
        background: var(--bg-card);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-md);
        padding: 2.5rem 2rem;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .developer-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-grad);
        opacity: 0.7;
        transition: var(--transition-fast);
    }
    
    .developer-card:hover {
        transform: translateY(-10px) scale(1.02);
        border-color: var(--primary-color);
        box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.25);
    }
    
    .developer-card:hover::before {
        height: 6px;
        opacity: 1;
    }
    
    .dev-avatar-wrapper {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        padding: 4px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        margin-bottom: 1.5rem;
        position: relative;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }
    
    .dev-avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid var(--bg-card);
        display: block;
    }
    
    .dev-avatar-fallback {
        width: calc(100% - 8px);
        height: calc(100% - 8px);
        border-radius: 50%;
        background: linear-gradient(135deg, #1e293b, #0f172a);
        align-items: center;
        justify-content: center;
        font-family: 'Outfit', sans-serif;
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-primary);
        text-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
    }
    
    .dev-role {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--secondary-color);
        letter-spacing: 1.5px;
        margin-bottom: 0.5rem;
    }
    
    .dev-name {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 1.25rem;
        letter-spacing: -0.5px;
    }
    
    .dev-signature-box {
        margin-top: auto;
        width: 100%;
        padding-top: 1rem;
        border-top: 1px dashed var(--glass-border);
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    
    .dev-signature {
        font-family: 'Mrs Saint Delafield', cursive;
        font-size: 3.5rem;
        color: #818cf8;
        line-height: 1;
        margin-bottom: -0.5rem;
        transform: rotate(-6deg);
        user-select: none;
        text-shadow: 0 0 8px rgba(129, 140, 248, 0.4);
    }
    
    .dev-signature.harika {
        font-family: 'Caveat', cursive;
        font-size: 2.25rem;
        font-weight: 700;
        color: #34d399;
        transform: rotate(-4deg);
        text-shadow: 0 0 8px rgba(52, 211, 153, 0.4);
    }
    
    .dev-signature.kalpana {
        font-family: 'Playfair Display', serif;
        font-style: italic;
        font-size: 1.75rem;
        font-weight: 600;
        color: #38bdf8;
        transform: rotate(-2deg);
        text-shadow: 0 0 8px rgba(56, 189, 248, 0.4);
    }
</style>
@endsection

@section('content')
<div class="animate-slide-in" style="margin-top: 1rem; margin-bottom: 4rem;">
    
    <!-- Immersive Glowing Hero Area -->
    <header class="premium-card mb-3" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.7), rgba(17, 24, 39, 0.7)); padding: 4.5rem 2.5rem; text-align: center; border-color: rgba(99, 102, 241, 0.25); position: relative; margin-bottom: 3rem; overflow: hidden; display: flex; flex-direction: column; align-items: center; justify-content: center;">
        <div style="position: absolute; top: -50px; left: -50px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -50px; right: -50px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(6, 182, 212, 0.15) 0%, transparent 70%); pointer-events: none;"></div>
        
        <span class="role-badge role-student" style="margin-bottom: 1.5rem; letter-spacing: 1px; font-weight: 800; font-size: 0.85rem; padding: 0.3rem 0.8rem;">UNIVERSITY ONLINE SYLLABUS</span>
        
        <h1 style="font-size: 3.25rem; font-weight: 800; line-height: 1.15; margin-bottom: 1.25rem; max-width: 900px; letter-spacing: -1.5px;">
            A Higher Grade of <span style="background: linear-gradient(135deg, #6366f1 0%, #06b6d4 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Academic Administration</span>
        </h1>
        
        <p style="color: var(--text-secondary); font-size: 1.15rem; max-width: 720px; line-height: 1.7; margin-bottom: 2.5rem;">
            EduPortal streamlines university courses, assignment submissions, grading center workflows, and student timeline metrics into one ultra-premium unified space.
        </p>
        
        <div style="display: flex; gap: 1.25rem; flex-wrap: wrap; justify-content: center;">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary" style="padding: 0.8rem 2rem; font-size: 1rem; border-radius: var(--radius-sm);">
                    <span class="material-symbols-outlined">dashboard</span> Enter Academic Portal
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-primary" style="padding: 0.8rem 2rem; font-size: 1rem; border-radius: var(--radius-sm);">
                    <span class="material-symbols-outlined">login</span> Sign In to Portal
                </a>
                <a href="{{ route('register') }}" class="btn-secondary" style="padding: 0.8rem 2rem; font-size: 1rem; border-radius: var(--radius-sm);">
                    <span class="material-symbols-outlined">person_add</span> Create Student Account
                </a>
            @endauth
        </div>
    </header>

    <!-- Immersive Interactive Image Carousel Section -->
    <section class="premium-card mb-3" style="padding: 0; overflow: hidden; border-color: rgba(6, 182, 212, 0.25); height: 420px; position: relative; margin-bottom: 3.5rem;">
        <div class="carousel-container" style="position: relative; width: 100%; height: 100%;">
            
            <!-- Slide 1 -->
            <div class="carousel-slide active" style="position: absolute; top:0; left:0; width:100%; height:100%; opacity: 1; transition: opacity 0.8s ease; background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.5)), url('{{ asset('images/campus_library.png') }}') center/cover no-repeat;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(11, 15, 25, 0.95) 0%, rgba(11, 15, 25, 0.3) 100%); padding: 2.5rem; text-align: left;">
                    <span class="role-badge role-professor" style="margin-bottom: 0.5rem; display: inline-block;">CAMPUS RESOURCE HUB</span>
                    <h3 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.6);">Futuristic Digital Campus Library</h3>
                    <p style="color: var(--text-secondary); max-width: 750px; font-size: 0.95rem; text-shadow: 0 1px 2px rgba(0,0,0,0.6);">Explore university-level reference textbooks, slide attachments, and full lecture materials organized neatly inside the cloud syllabus repository.</p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide" style="position: absolute; top:0; left:0; width:100%; height:100%; opacity: 0; transition: opacity 0.8s ease; background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.5)), url('{{ asset('images/classroom_collaboration.png') }}') center/cover no-repeat;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(11, 15, 25, 0.95) 0%, rgba(11, 15, 25, 0.3) 100%); padding: 2.5rem; text-align: left;">
                    <span class="role-badge role-student" style="margin-bottom: 0.5rem; display: inline-block;">INSTRUCTOR SUITE</span>
                    <h3 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.6);">Interactive Lecture Arenas</h3>
                    <p style="color: var(--text-secondary); max-width: 750px; font-size: 0.95rem; text-shadow: 0 1px 2px rgba(0,0,0,0.6);">Faculty members build, structure, and direct course lessons seamlessly. Track student timelines and progression graphs automatically.</p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide" style="position: absolute; top:0; left:0; width:100%; height:100%; opacity: 0; transition: opacity 0.8s ease; background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.5)), url('{{ asset('images/student_hub.png') }}') center/cover no-repeat;">
                <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(11, 15, 25, 0.95) 0%, rgba(11, 15, 25, 0.3) 100%); padding: 2.5rem; text-align: left;">
                    <span class="role-badge role-admin" style="margin-bottom: 0.5rem; display: inline-block;">COLLEGIATE NETWORK</span>
                    <h3 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.6);">Academic Collaboration & Forums</h3>
                    <p style="color: var(--text-secondary); max-width: 750px; font-size: 0.95rem; text-shadow: 0 1px 2px rgba(0,0,0,0.6);">Collaborate with fellow peers and professors. Ask queries on complex modules inside localized, threaded class forums.</p>
                </div>
            </div>

            <!-- Left and Right Controls -->
            <button id="carousel-prev" style="position: absolute; top: 50%; left: 1.5rem; transform: translateY(-50%); background: rgba(11, 15, 25, 0.65); border: 1px solid var(--glass-border); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: white; transition: all 0.3s ease; z-index: 10;"><span class="material-symbols-outlined">chevron_left</span></button>
            <button id="carousel-next" style="position: absolute; top: 50%; right: 1.5rem; transform: translateY(-50%); background: rgba(11, 15, 25, 0.65); border: 1px solid var(--glass-border); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; color: white; transition: all 0.3s ease; z-index: 10;"><span class="material-symbols-outlined">chevron_right</span></button>

            <!-- Dots indicators -->
            <div style="position: absolute; top: 1.5rem; right: 1.5rem; display: flex; gap: 0.5rem; z-index: 10;">
                <span class="carousel-dot active" style="width: 10px; height: 10px; border-radius: 50%; background: var(--primary-color); cursor: pointer; transition: all 0.3s ease;"></span>
                <span class="carousel-dot" style="width: 10px; height: 10px; border-radius: 50%; background: var(--text-muted); cursor: pointer; transition: all 0.3s ease;"></span>
                <span class="carousel-dot" style="width: 10px; height: 10px; border-radius: 50%; background: var(--text-muted); cursor: pointer; transition: all 0.3s ease;"></span>
            </div>
        </div>
    </section>

    <!-- Key University Metrics -->
    <div class="stats-row" style="margin-bottom: 4rem;">
        <div class="stat-widget" style="padding: 1.75rem;">
            <div class="stat-icon-wrapper primary">
                <span class="material-symbols-outlined">trending_up</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">98.4%</span>
                <span class="stat-label">Syllabus Completion</span>
            </div>
        </div>
        
        <div class="stat-widget" style="padding: 1.75rem;">
            <div class="stat-icon-wrapper secondary">
                <span class="material-symbols-outlined">group</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">1,200+</span>
                <span class="stat-label">Enrolled Students</span>
            </div>
        </div>

        <div class="stat-widget" style="padding: 1.75rem;">
            <div class="stat-icon-wrapper secondary" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                <span class="material-symbols-outlined">star</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">4.9 / 5.0</span>
                <span class="stat-label">Academic Rating</span>
            </div>
        </div>

        <div class="stat-widget" style="padding: 1.75rem;">
            <div class="stat-icon-wrapper accent">
                <span class="material-symbols-outlined">speed</span>
            </div>
            <div class="stat-data">
                <span class="stat-value">12ms</span>
                <span class="stat-label">Response Metric</span>
            </div>
        </div>
    </div>

    <!-- Triple Workspace Highlights (Interactive Cards) -->
    <h2 style="font-size: 2.25rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Explore system <span>Workspaces</span></h2>
    <p style="text-align: center; color: var(--text-secondary); margin-bottom: 3rem; font-size: 1rem;">Experience a visual walkthrough tailored to every campus member</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; margin-bottom: 5rem;">
        
        <!-- Workspace 1: Students -->
        <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(16, 185, 129, 0.15);">
            <div>
                <div style="width: 55px; height: 55px; background: rgba(16, 185, 129, 0.12); color: #10b981; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                    <span class="material-symbols-outlined" style="font-size: 2rem;">school</span>
                </div>
                <h3 class="card-title" style="font-size: 1.35rem; margin-bottom: 0.75rem;">Student Learning Suite</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; color: var(--text-secondary); font-size: 0.9rem;">
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #10b981; font-size: 1.1rem; font-weight: bold;">done</span>
                        Dynamic Lesson Viewer & Sidebar
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #10b981; font-size: 1.1rem; font-weight: bold;">done</span>
                        Linear Progress Metrics & Checkboxes
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #10b981; font-size: 1.1rem; font-weight: bold;">done</span>
                        Homework Text & File Uploader
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #10b981; font-size: 1.1rem; font-weight: bold;">done</span>
                        Threaded Forums & Nested Discussions
                    </li>
                </ul>
            </div>
            <div style="margin-top: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1rem; text-align: right;">
                <span style="font-size: 0.8rem; font-weight: 700; color: #10b981; text-transform: uppercase;">LEARNER PORTAL</span>
            </div>
        </div>

        <!-- Workspace 2: Professors -->
        <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(14, 165, 233, 0.15);">
            <div>
                <div style="width: 55px; height: 55px; background: rgba(14, 165, 233, 0.12); color: #0ea5e9; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                    <span class="material-symbols-outlined" style="font-size: 2rem;">menu_book</span>
                </div>
                <h3 class="card-title" style="font-size: 1.35rem; margin-bottom: 0.75rem;">Faculty Course Manager</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; color: var(--text-secondary); font-size: 0.9rem;">
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #0ea5e9; font-size: 1.1rem; font-weight: bold;">done</span>
                        Interactive Course & Lesson Outliner
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #0ea5e9; font-size: 1.1rem; font-weight: bold;">done</span>
                        Structured Homework Creator & Deadlines
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #0ea5e9; font-size: 1.1rem; font-weight: bold;">done</span>
                        Faculty Assessment Center Queue
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #0ea5e9; font-size: 1.1rem; font-weight: bold;">done</span>
                        Progress Charts per Enrolled Student
                    </li>
                </ul>
            </div>
            <div style="margin-top: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1rem; text-align: right;">
                <span style="font-size: 0.8rem; font-weight: 700; color: #0ea5e9; text-transform: uppercase;">FACULTY PORTAL</span>
            </div>
        </div>

        <!-- Workspace 3: Admin -->
        <div class="premium-card" style="display: flex; flex-direction: column; justify-content: space-between; border-color: rgba(239, 68, 68, 0.15);">
            <div>
                <div style="width: 55px; height: 55px; background: rgba(239, 68, 68, 0.12); color: #ef4444; border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.5rem;">
                    <span class="material-symbols-outlined" style="font-size: 2rem;">admin_panel_settings</span>
                </div>
                <h3 class="card-title" style="font-size: 1.35rem; margin-bottom: 0.75rem;">University Administration</h3>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.75rem; color: var(--text-secondary); font-size: 0.9rem;">
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #ef4444; font-size: 1.1rem; font-weight: bold;">done</span>
                        Establish Academic Departments
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #ef4444; font-size: 1.1rem; font-weight: bold;">done</span>
                        University-wide User Registrations
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #ef4444; font-size: 1.1rem; font-weight: bold;">done</span>
                        Course Listings and Faculty Mapping
                    </li>
                    <li style="display: flex; align-items: center; gap: 0.5rem;">
                        <span class="material-symbols-outlined" style="color: #ef4444; font-size: 1.1rem; font-weight: bold;">done</span>
                        Global Usage Statistics Tracker
                    </li>
                </ul>
            </div>
            <div style="margin-top: 2rem; border-top: 1px solid var(--glass-border); padding-top: 1rem; text-align: right;">
                <span style="font-size: 0.8rem; font-weight: 700; color: #ef4444; text-transform: uppercase;">ADMIN SUITE</span>
            </div>
        </div>

    </div>

    <!-- Academic Values Grid Section -->
    <section style="margin-bottom: 5rem;">
        <h2 style="font-size: 2.25rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Core <span>University Guidelines</span></h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 3rem; font-size: 1.05rem;">How we safeguard academic growth and collaboration</p>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
            <div class="stat-widget" style="flex-direction: column; align-items: flex-start; gap: 1rem; padding: 2rem; background: var(--bg-panel);">
                <div class="stat-icon-wrapper primary" style="background: rgba(99,102,241,0.12); color: var(--primary-color);">
                    <span class="material-symbols-outlined">verified_user</span>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 800;">Academic Integrity</h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6;">EduPortal enforces course boundaries. Only assigned professors direct syllabus edits, and student files are secured privately.</p>
            </div>

            <div class="stat-widget" style="flex-direction: column; align-items: flex-start; gap: 1rem; padding: 2rem; background: var(--bg-panel);">
                <div class="stat-icon-wrapper secondary" style="background: rgba(14,165,233,0.12); color: var(--secondary-color);">
                    <span class="material-symbols-outlined">sync</span>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 800;">Instant Syncing</h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6;">Grades are synchronized instantly. Real-time checklist checkboxes display student linear progression live to instructors.</p>
            </div>

            <div class="stat-widget" style="flex-direction: column; align-items: flex-start; gap: 1rem; padding: 2rem; background: var(--bg-panel);">
                <div class="stat-icon-wrapper accent" style="background: rgba(244,63,94,0.12); color: var(--accent-color);">
                    <span class="material-symbols-outlined">security</span>
                </div>
                <h4 style="font-size: 1.15rem; font-weight: 800;">Fortified Protection</h4>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6;">Strict form check validation algorithms protect logins. Passwords undergo rigorous checks on length, case, symbols, and confirmation match.</p>
            </div>
        </div>
    </section>

    <!-- Developer Corner Section -->
    <section class="developer-corner-section">
        <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -100px; left: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, transparent 70%); pointer-events: none;"></div>

        <h2 style="font-size: 2.25rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Developer <span>Corner</span></h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 1.05rem;">The creative engineering minds and architects behind the EduPortal ecosystem</p>
        
        <div class="developer-grid">
            <!-- Member 1: Bhashkar Anand -->
            <div class="developer-card">
                <div class="dev-avatar-wrapper">
                    <!-- Premium fallback initials -->
                    <div class="dev-avatar-fallback" style="position: absolute; top: 4px; left: 4px; z-index: 1; display: flex;">BA</div>
                    <!-- Smart auto-loading avatar overlay -->
                    <img src="{{ asset('images/dev_bhashkar.jpg') }}" alt="Bhashkar Anand" class="dev-avatar-img" style="position: relative; z-index: 2; display: none;" onload="this.style.display='block';">
                </div>
                <span class="dev-role">System Architect & Lead Developer</span>
                <h3 class="dev-name">Bhashkar Anand</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem; max-width: 250px;">
                    Engineered core system routers, bespoke Eloquent schemas, and database seed matrices.
                </p>
                <div class="dev-signature-box">
                    <span class="dev-signature">Bhashkar Anand</span>
                    <span style="font-size: 0.65rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px; margin-top: 0.5rem;">Digital Signature</span>
                </div>
            </div>

            <!-- Member 2: Kalpana -->
            <div class="developer-card" style="border-color: rgba(56, 189, 248, 0.15);">
                <div class="dev-avatar-wrapper" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8);">
                    <div class="dev-avatar-fallback" style="position: absolute; top: 4px; left: 4px; z-index: 1; display: flex; text-shadow: 0 0 10px rgba(14, 165, 233, 0.5);">K</div>
                    <img src="{{ asset('images/dev_kalpana.jpg') }}" alt="Kalpana" class="dev-avatar-img" style="position: relative; z-index: 2; display: none;" onload="this.style.display='block';">
                </div>
                <span class="dev-role" style="color: #38bdf8;">Co-Founder & Director of Engineering</span>
                <h3 class="dev-name">Kalpana</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem; max-width: 250px;">
                    Architected the core system layout pipelines, modular classroom engines, and coordinated the software development lifecycle.
                </p>
                <div class="dev-signature-box">
                    <span class="dev-signature kalpana">Kalpana</span>
                    <span style="font-size: 0.65rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px; margin-top: 0.5rem;">Digital Signature</span>
                </div>
            </div>

            <!-- Member 3: Harika -->
            <div class="developer-card" style="border-color: rgba(52, 211, 153, 0.15);">
                <div class="dev-avatar-wrapper" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <div class="dev-avatar-fallback" style="position: absolute; top: 4px; left: 4px; z-index: 1; display: flex; text-shadow: 0 0 10px rgba(16, 185, 129, 0.5);">H</div>
                    <img src="{{ asset('images/dev_harika.jpg') }}" alt="Harika" class="dev-avatar-img" style="position: relative; z-index: 2; display: none;" onload="this.style.display='block';">
                </div>
                <span class="dev-role" style="color: #10b981;">Frontend Engineer & UI Designer</span>
                <h3 class="dev-name">Harika</h3>
                <p style="font-size: 0.85rem; color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem; max-width: 250px;">
                    Sculpted premium glassmorphism layouts, CSS micro-animations, and fluid responsive behaviors.
                </p>
                <div class="dev-signature-box">
                    <span class="dev-signature harika">Harika</span>
                    <span style="font-size: 0.65rem; text-transform: uppercase; color: var(--text-muted); letter-spacing: 1px; margin-top: 0.5rem;">Digital Signature</span>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Accordions Section -->
    <section style="margin-bottom: 5rem; max-width: 800px; margin-left: auto; margin-right: auto;">
        <h2 style="font-size: 2.25rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Campus <span>FAQ Portal</span></h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 3rem; font-size: 1.05rem;">Clear answers to common questions about university learning</p>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <!-- FAQ 1 -->
            <div class="premium-card" style="padding: 1.25rem 1.5rem; cursor: pointer;" onclick="toggleFaq(this)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary);">How do I enroll in a course?</h4>
                    <span class="material-symbols-outlined faq-arrow" style="transition: transform 0.3s ease;">expand_more</span>
                </div>
                <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s cubic-bezier(0, 1, 0, 1); margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
                    Students can browse the 'Explore Catalog' tab on their dashboard to view available subjects. With a single click, you enroll instantly and access modular lecture guides, worksheets, and course forum panels.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="premium-card" style="padding: 1.25rem 1.5rem; cursor: pointer;" onclick="toggleFaq(this)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary);">How are lesson completions monitored?</h4>
                    <span class="material-symbols-outlined faq-arrow" style="transition: transform 0.3s ease;">expand_more</span>
                </div>
                <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s cubic-bezier(0, 1, 0, 1); margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
                    In the student classroom view, each lecture includes an interactive 'Mark Completed' checkbox. Toggling this checkbox instantly registers your progress, updating the linear progress metrics on both your and the instructor's dashboards.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="premium-card" style="padding: 1.25rem 1.5rem; cursor: pointer;" onclick="toggleFaq(this)">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="font-size: 1.05rem; font-weight: 700; color: var(--text-primary);">Are course file attachments supported?</h4>
                    <span class="material-symbols-outlined faq-arrow" style="transition: transform 0.3s ease;">expand_more</span>
                </div>
                <div class="faq-answer" style="max-height: 0; overflow: hidden; transition: max-height 0.3s cubic-bezier(0, 1, 0, 1); margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.9rem; line-height: 1.6;">
                    Yes. Professors can append reference lecture slide links (e.g. PDFs, slideshows) directly inside the course modules. Students can download them directly within their classroom sidebar pane.
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Feedback Corner Section -->
    <section class="premium-card" style="max-width: 800px; margin: 0 auto 5rem auto; padding: 3rem 2.5rem; border-color: rgba(99, 102, 241, 0.2); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
        <div style="position: absolute; bottom: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 70%); pointer-events: none;"></div>
        
        <h2 style="font-size: 2.25rem; font-weight: 800; text-align: center; margin-bottom: 0.5rem; letter-spacing: -0.5px;">Feedback & <span>Contact Us</span></h2>
        <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2.5rem; font-size: 1.05rem;">Have a suggestion or query? Share your thoughts to help us improve the platform.</p>

        <form action="{{ route('contact.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Full Name -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="contact_name" class="form-label">Full Name</label>
                    <input type="text" name="name" id="contact_name" class="form-control" placeholder="Your Name" value="{{ old('name') }}" required>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email Address -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="contact_email" class="form-label">Email Address</label>
                    <input type="email" name="email" id="contact_email" class="form-control" placeholder="you@example.com" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Subject Type -->
            <div class="form-group" style="margin-bottom: 0;">
                <label for="contact_type" class="form-label">Feedback Type</label>
                <select name="type" id="contact_type" class="form-control" style="background: var(--bg-input); color: var(--text-primary); cursor: pointer;" required>
                    <option value="improvement" {{ old('type') == 'improvement' ? 'selected' : '' }}>Suggestion for Improvement</option>
                    <option value="query" {{ old('type') == 'query' ? 'selected' : '' }}>General Academic Query</option>
                    <option value="bug" {{ old('type') == 'bug' ? 'selected' : '' }}>Technical Bug Report</option>
                    <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other Suggestions</option>
                </select>
                @error('type')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <!-- Message Area -->
            <div class="form-group" style="margin-bottom: 0;">
                <label for="contact_message" class="form-label">Your Message</label>
                <textarea name="message" id="contact_message" class="form-control" rows="5" placeholder="Share your suggestions, review comments or academic inquiries with our core developers..." style="resize: vertical; min-height: 120px;" required>{{ old('message') }}</textarea>
                @error('message')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-primary" style="justify-content: center; align-self: flex-end; padding: 0.75rem 2rem; font-size: 0.95rem; margin-top: 1rem; border-radius: var(--radius-sm);">
                <span class="material-symbols-outlined">send</span> Send Feedback
            </button>
        </form>
    </section>

</div>
@endsection


@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Carousel logic
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');
        let currentIdx = 0;
        let timer = null;

        function showSlide(index) {
            slides[currentIdx].style.opacity = '0';
            dots[currentIdx].classList.remove('active');
            dots[currentIdx].style.background = 'var(--text-muted)';
            
            currentIdx = (index + slides.length) % slides.length;
            
            slides[currentIdx].style.opacity = '1';
            dots[currentIdx].classList.add('active');
            dots[currentIdx].style.background = 'var(--primary-color)';
        }

        function nextSlide() {
            showSlide(currentIdx + 1);
        }

        function prevSlide() {
            showSlide(currentIdx - 1);
        }

        nextBtn.addEventListener('click', () => {
            nextSlide();
            resetTimer();
        });

        prevBtn.addEventListener('click', () => {
            prevSlide();
            resetTimer();
        });

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                showSlide(idx);
                resetTimer();
            });
        });

        function startTimer() {
            timer = setInterval(nextSlide, 5000);
        }

        function resetTimer() {
            clearInterval(timer);
            startTimer();
        }

        startTimer();
    });

    // FAQ Accordion Toggle
    function toggleFaq(card) {
        const answer = card.querySelector('.faq-answer');
        const arrow = card.querySelector('.faq-arrow');
        const isOpen = answer.style.maxHeight !== '0px' && answer.style.maxHeight !== '';
        
        if (isOpen) {
            answer.style.maxHeight = '0px';
            arrow.style.transform = 'rotate(0deg)';
        } else {
            // Close other FAQs
            document.querySelectorAll('.faq-answer').forEach(el => el.style.maxHeight = '0px');
            document.querySelectorAll('.faq-arrow').forEach(el => el.style.transform = 'rotate(0deg)');
            
            answer.style.maxHeight = '300px';
            arrow.style.transform = 'rotate(180deg)';
        }
    }
</script>
@endsection
