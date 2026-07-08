@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-chip">
                    <i class="bi bi-heart-pulse me-2"></i> AI-Powered Maternal Health
                </div>
                <h1 class="hero-title">Saving Mothers, <span>Securing Futures</span></h1>
                <p class="hero-subtitle">
                    MamaCare AI delivers intelligent maternal health support for every mother, everywhere —
                    from remote villages to urban clinics, in English or Swahili.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 rounded-pill" style="background: var(--mc-teal); border: none;">
                        Get Started
                    </a>
                    <a href="#features" class="btn btn-outline-secondary btn-lg px-5 rounded-pill">
                        Learn More
                    </a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div>
                        <div class="h3 fw-bold mb-0" style="color: var(--mc-teal);">24/7</div>
                        <small class="text-muted">AI Support</small>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-0" style="color: var(--mc-teal);">USSD</div>
                        <small class="text-muted">No Internet Needed</small>
                    </div>
                    <div>
                        <div class="h3 fw-bold mb-0" style="color: var(--mc-teal);">EN/SW</div>
                        <small class="text-muted">Bilingual</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="hero-image-container position-relative">
                    <img src="{{ asset('african-pregnant-woman-touching-her-weeks-belly_926199-4370173.jpg') }}" alt="MamaCare AI" class="hero-image-main">
                    <div class="hero-card-floating" style="bottom: 40px; left: -30px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: var(--mc-teal-light); color: var(--mc-teal);">
                                <i class="bi bi-shield-check fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Safe Pregnancy</div>
                                <small class="text-muted">AI risk assessment</small>
                            </div>
                        </div>
                    </div>
                    <div class="hero-card-floating" style="top: 40px; right: -20px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #fff8e1; color: var(--mc-accent);">
                                <i class="bi bi-chat-dots fs-4"></i>
                            </div>
                            <div>
                                <div class="fw-bold">Instant Help</div>
                                <small class="text-muted">Chat & USSD</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="section-padding bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">Built for Every Mother's Journey</h2>
                <p class="text-muted fs-5">Comprehensive tools designed to support maternal health from pregnancy through postpartum.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-robot"></i>
                    </div>
                    <h4 class="fw-bold mb-3">AI Health Assistant</h4>
                    <p class="text-muted mb-0">Get instant answers to pregnancy questions, symptom checks, and personalized health guidance.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Appointment Tracking</h4>
                    <p class="text-muted mb-0">Never miss a prenatal visit with smart reminders and local clinic scheduling.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Risk Detection</h4>
                    <p class="text-muted mb-0">Early warning system identifies danger signs and connects mothers to care quickly.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h4 class="fw-bold mb-3">USSD & SMS Access</h4>
                    <p class="text-muted mb-0">Reach mothers without smartphones or internet through simple mobile codes.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Community Support</h4>
                    <p class="text-muted mb-0">Connect mothers with local health workers, support groups, and trusted resources.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Health Insights</h4>
                    <p class="text-muted mb-0">Track vital signs, pregnancy milestones, and receive data-driven recommendations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Section -->
<section id="impact" class="section-padding" style="background: var(--mc-teal);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 text-white mb-5 mb-lg-0">
                <h2 class="section-title text-white">Real Impact for Real Mothers</h2>
                <p class="opacity-75 fs-5 mb-4">
                    In low-resource settings, timely information and access to care can mean the difference between life and death. MamaCare AI bridges that gap.
                </p>
                <div class="row g-4">
                    <div class="col-6">
                        <div class="display-4 fw-bold">70%</div>
                        <p class="opacity-75 mb-0">of maternal deaths are preventable with timely care</p>
                    </div>
                    <div class="col-6">
                        <div class="display-4 fw-bold">50%</div>
                        <p class="opacity-75 mb-0">of women in rural areas lack access to skilled birth attendants</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-6">
                        <div class="bg-white rounded-4 p-4 text-center h-100">
                            <div class="display-5 fw-bold" style="color: var(--mc-teal);">10k+</div>
                            <p class="text-muted mb-0">Mothers Supported</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-4 p-4 text-center h-100">
                            <div class="display-5 fw-bold" style="color: var(--mc-teal);">500+</div>
                            <p class="text-muted mb-0">Health Workers</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-4 p-4 text-center h-100">
                            <div class="display-5 fw-bold" style="color: var(--mc-teal);">24/7</div>
                            <p class="text-muted mb-0">AI Availability</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-4 p-4 text-center h-100">
                            <div class="display-5 fw-bold" style="color: var(--mc-teal);">2</div>
                            <p class="text-muted mb-0">Languages</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Solutions Section -->
<section id="solutions" class="section-padding bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">How It Works</h2>
                <p class="text-muted fs-5">Simple, accessible, and designed for the realities of maternal healthcare.</p>
            </div>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <img src="{{ asset('black-pregnant-women-posing_23-2151446109.jpg') }}" alt="MamaCare Solutions" class="img-fluid rounded-4 shadow-lg">
            </div>
            <div class="col-lg-6">
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--mc-teal);">1</div>
                    </div>
                    <div class="ms-4">
                        <h4 class="fw-bold">Sign Up in Seconds</h4>
                        <p class="text-muted">Create an account via web, USSD, or with help from a community health worker.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--mc-teal);">2</div>
                    </div>
                    <div class="ms-4">
                        <h4 class="fw-bold">Get Personalized Guidance</h4>
                        <p class="text-muted">Receive stage-based pregnancy tips, appointment reminders, and risk assessments.</p>
                    </div>
                </div>
                <div class="d-flex mb-4">
                    <div class="flex-shrink-0">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; background: var(--mc-teal);">3</div>
                    </div>
                    <div class="ms-4">
                        <h4 class="fw-bold">Connect to Care</h4>
                        <p class="text-muted">When needed, MamaCare AI connects mothers to nearby clinics and emergency services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section id="partners" class="section-padding" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="section-title">Trusted Partners</h2>
                <p class="text-muted fs-5">Working together to improve maternal health outcomes across communities.</p>
            </div>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="bg-white rounded-4 p-4 text-center h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-hospital fs-1" style="color: var(--mc-teal);"></i>
                        <div class="fw-bold mt-2">Ministry of Health</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white rounded-4 p-4 text-center h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-globe fs-1" style="color: var(--mc-teal);"></i>
                        <div class="fw-bold mt-2">WHO Partners</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white rounded-4 p-4 text-center h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-heart-pulse fs-1" style="color: var(--mc-teal);"></i>
                        <div class="fw-bold mt-2">Local Clinics</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-white rounded-4 p-4 text-center h-100 d-flex align-items-center justify-content-center">
                    <div>
                        <i class="bi bi-people-fill fs-1" style="color: var(--mc-teal);"></i>
                        <div class="fw-bold mt-2">Community Groups</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="rounded-4 p-5 p-lg-6 text-center text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--mc-teal) 0%, var(--mc-teal-dark) 100%);">
            <div class="position-relative z-1">
                <h2 class="display-5 fw-bold mb-4">Ready to Transform Maternal Care?</h2>
                <p class="fs-5 opacity-75 mb-4 mx-auto" style="max-width: 600px;">
                    Join thousands of mothers, health workers, and partners using MamaCare AI to save lives.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 rounded-pill fw-bold" style="color: var(--mc-teal);">
                        Get Started Today
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 rounded-pill">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
