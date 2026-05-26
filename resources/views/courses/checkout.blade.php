@extends('layouts.app')

@section('title', 'Secure Checkout - ' . $course->code)

@section('content')
<div class="animate-slide-in" style="max-width: 960px; margin: 0 auto; padding-bottom: 4rem;">
    
    <div class="page-header">
        <h1 class="page-title">Secure <span>Course Checkout</span></h1>
        <a href="{{ route('student.courses') }}" class="btn-secondary">
            <span class="material-symbols-outlined">arrow_back</span> Cancel Checkout
        </a>
    </div>

    <!-- Transaction Loading / Success Overlay -->
    <div id="payment-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(11, 15, 25, 0.9); z-index: 2000; align-items: center; justify-content: center; flex-direction: column; gap: 1.5rem; backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);">
        <div class="top-nav-decor" style="position: absolute; top:0; left:0;"></div>
        
        <div id="payment-loader" style="display: flex; flex-direction: column; align-items: center; gap: 1.5rem;">
            <div class="author-avatar animate-pulse" style="width: 80px; height: 80px; font-size: 2.5rem; background: var(--primary-grad); box-shadow: var(--shadow-primary);">
                💳
            </div>
            <h2 style="font-size: 1.75rem; font-weight: 800; text-align: center;" id="loader-title">Verifying Payment Details...</h2>
            <p style="color: var(--text-secondary); font-size: 0.95rem; text-align: center; max-width: 320px;" id="loader-desc">Securing gateway handshake with collegiate server networks. Do not close this page.</p>
            
            <div class="progress-bar-container" style="width: 250px; margin-top: 1rem;">
                <div id="loader-progress" class="progress-bar-fill" style="width: 5%;"></div>
            </div>
        </div>
    </div>

    <!-- Dual Column Checkout Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 2rem; align-items: start;">
        
        <!-- ================= PANEL 1: ORDER SUMMARY ================= -->
        <div class="premium-card" style="border-color: rgba(99, 102, 241, 0.2);">
            <h3 class="card-title" style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.5rem;">🛍️ Purchase Summary</h3>
            
            <span class="role-badge role-professor" style="margin-bottom: 0.5rem; display: inline-block;">{{ $course->department->name }}</span>
            <h4 style="font-size: 1.25rem; font-weight: 800; color: var(--text-primary); margin-bottom: 0.5rem;">{{ $course->code }}: {{ $course->title }}</h4>
            <p style="color: var(--text-secondary); font-size: 0.85rem; line-height: 1.5; margin-bottom: 1.5rem;">{{ $course->description }}</p>
            
            <div style="background: rgba(0, 0, 0, 0.25); border: 1px solid var(--glass-border); border-radius: var(--radius-sm); padding: 1.25rem; margin-bottom: 1.5rem;">
                <div class="flex-between" style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.5rem;">
                    <span>Course Registration Fee</span>
                    <span>${{ number_format($course->price, 2) }}</span>
                </div>
                <div class="flex-between" style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 0.75rem; border-bottom: 1px dashed var(--glass-border); padding-bottom: 0.75rem;">
                    <span>Secure Academic Handling</span>
                    <span style="color: var(--success-color); font-weight: bold;">FREE</span>
                </div>
                <div class="flex-between" style="font-size: 1.15rem; font-weight: 800; color: var(--text-primary);">
                    <span>Total Cost Due</span>
                    <span style="color: var(--secondary-color);">${{ number_format($course->price, 2) }}</span>
                </div>
            </div>

            <!-- Trust Badges -->
            <div style="display: flex; flex-direction: column; gap: 0.75rem; font-size: 0.8rem; color: var(--text-secondary);">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="material-symbols-outlined" style="color: var(--success-color); font-size: 1.1rem; font-weight: bold;">shield</span>
                    <span>Institutional AES-256 secure encryption protocols active.</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="material-symbols-outlined" style="color: var(--success-color); font-size: 1.1rem; font-weight: bold;">lock_open</span>
                    <span>Course unlocks immediately upon successful payment sync.</span>
                </div>
            </div>
        </div>

        <!-- ================= PANEL 2: STRIPE-STYLE CREDIT CARD FORM ================= -->
        <div class="premium-card">
            
            <!-- Real-time credit card mock-up widget -->
            <div style="position: relative; width: 100%; height: 180px; background: var(--primary-grad); border-radius: var(--radius-md); padding: 1.5rem; margin-bottom: 2rem; box-shadow: var(--shadow-primary); display: flex; flex-direction: column; justify-content: space-between; overflow: hidden;">
                <!-- Decorative background elements -->
                <div style="position: absolute; right: -30px; bottom: -30px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%); pointer-events: none;"></div>
                
                <div class="flex-between">
                    <span style="font-size: 1.25rem; font-weight: 800; font-style: italic; color: white;">EduPortal</span>
                    <span style="font-size: 0.75rem; color: rgba(255,255,255,0.7); font-weight: 800; border: 1px solid rgba(255,255,255,0.4); padding: 0.1rem 0.5rem; border-radius: 4px;">SECURE PAY</span>
                </div>

                <div style="display: flex; gap: 0.4rem; align-items: center; margin-top: 0.5rem;">
                    <span style="width: 32px; height: 22px; background: #e2e8f0; border-radius: 4px; display: inline-block; opacity: 0.85;"></span>
                    <span style="font-size: 0.6rem; color: rgba(255,255,255,0.5);">MICROCHIP</span>
                </div>

                <div>
                    <!-- Card Number Display -->
                    <div id="card-display-number" style="font-family: monospace; font-size: 1.25rem; color: white; letter-spacing: 2px; margin-bottom: 0.75rem; text-shadow: 0 1px 2px rgba(0,0,0,0.5);">
                        •••• •••• •••• ••••
                    </div>

                    <div class="flex-between" style="font-size: 0.7rem; text-transform: uppercase; color: rgba(255,255,255,0.7); letter-spacing: 0.5px;">
                        <div>
                            <span style="display: block; font-size: 0.55rem; color: rgba(255,255,255,0.5);">Cardholder Name</span>
                            <span id="card-display-name" style="font-weight: 700;">YOUR NAME HERE</span>
                        </div>
                        <div style="text-align: right;">
                            <span style="display: block; font-size: 0.55rem; color: rgba(255,255,255,0.5);">Expires</span>
                            <span id="card-display-expiry" style="font-weight: 700; font-family: monospace;">MM/YY</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billing Details Form -->
            <form action="{{ route('courses.enroll', $course->id) }}" method="POST" id="checkout-form">
                @csrf
                
                <div class="form-group">
                    <label for="card_name" class="form-label">Cardholder Full Name</label>
                    <input type="text" name="card_name" id="card_name" class="form-control" placeholder="e.g. Ada Lovelace" required value="{{ old('card_name') }}">
                    @error('card_name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="card_number" class="form-label">Credit Card Number</label>
                    <input type="text" name="card_number" id="card_number" class="form-control" placeholder="4111 2222 3333 4444" required maxlength="19" value="{{ old('card_number') }}" style="font-family: monospace;">
                    @error('card_number')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="expiry" class="form-label">Expiry Date</label>
                        <input type="text" name="expiry" id="expiry" class="form-control" placeholder="MM/YY" required maxlength="5" value="{{ old('expiry') }}" style="font-family: monospace; text-align: center;">
                        @error('expiry')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="cvv" class="form-label">CVV Code</label>
                        <input type="password" name="cvv" id="cvv" class="form-control" placeholder="•••" required maxlength="4" value="{{ old('cvv') }}" style="font-family: monospace; text-align: center;">
                        @error('cvv')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; justify-content: center; padding: 0.85rem; font-size: 1rem; margin-top: 1rem;">
                    <span class="material-symbols-outlined">lock</span> Complete Secure Payment
                </button>
            </form>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('card_name');
        const numberInput = document.getElementById('card_number');
        const expiryInput = document.getElementById('expiry');
        const cvvInput = document.getElementById('cvv');

        const nameDisplay = document.getElementById('card-display-name');
        const numberDisplay = document.getElementById('card-display-number');
        const expiryDisplay = document.getElementById('card-display-expiry');

        const form = document.getElementById('checkout-form');
        const overlay = document.getElementById('payment-overlay');
        const progress = document.getElementById('loader-progress');
        const loaderTitle = document.getElementById('loader-title');
        const loaderDesc = document.getElementById('loader-desc');

        // Sync cardholder name
        nameInput.addEventListener('input', function() {
            nameDisplay.textContent = this.value.toUpperCase() || 'YOUR NAME HERE';
        });

        // Format and sync credit card number (spaces every 4 digits)
        numberInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, ''); // strip all non-digits
            if (value.length > 16) value = value.slice(0, 16);
            
            // Format input value
            const formatted = value.match(/.{1,4}/g)?.join(' ') || '';
            this.value = formatted;

            // Sync display widget
            numberDisplay.textContent = formatted || '•••• •••• •••• ••••';
        });

        // Format expiry MM/YY (add slash after 2 digits)
        expiryInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 4) value = value.slice(0, 4);

            let formatted = value;
            if (value.length > 2) {
                formatted = value.slice(0, 2) + '/' + value.slice(2);
            }
            this.value = formatted;

            expiryDisplay.textContent = formatted || 'MM/YY';
        });

        // Form submit simulation handler
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // prevent instant submit for animation
            
            overlay.style.display = 'flex';
            
            let val = 5;
            const interval = setInterval(() => {
                val += Math.floor(Math.random() * 20) + 5;
                if (val >= 100) val = 100;
                
                progress.style.width = val + '%';

                if (val >= 35 && val < 65) {
                    loaderTitle.textContent = "Processing Transaction...";
                    loaderDesc.textContent = "Clearing secure token parameters. Do not close this tab.";
                } else if (val >= 65 && val < 90) {
                    loaderTitle.textContent = "Unlocking Collegiate Syllabus...";
                    loaderDesc.textContent = "Registering student enrollment and clearing course timelines.";
                } else if (val >= 100) {
                    clearInterval(interval);
                    form.submit(); // submit actual form
                }
            }, 300);
        });
    });
</script>
@endsection
