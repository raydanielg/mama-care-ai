@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Welcome Banner -->
    <div class="rounded-4 p-4 p-lg-5 mb-4 text-white" style="background: linear-gradient(135deg, var(--mc-teal) 0%, var(--mc-teal-dark) 100%);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-6 fw-bold mb-2">Welcome back, {{ $user->name }}!</h1>
                <p class="opacity-75 mb-0">Here's your maternal health overview for today.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('conversations.create') }}" class="btn btn-light fw-bold" style="color: var(--mc-teal);">
                    <i class="bi bi-chat-dots me-2"></i> Ask AI Assistant
                </a>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <!-- Quick Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: var(--mc-teal-light); color: var(--mc-teal);">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Next Appointment</div>
                            <div class="fw-bold">
                                @if($nextAppointment)
                                    {{ $nextAppointment->scheduled_at->format('M d') }}
                                @else
                                    Not scheduled
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: #fff8e1; color: var(--mc-accent);">
                            <i class="bi bi-heart-pulse fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Health Status</div>
                            <div class="fw-bold {{ $healthStatus['class'] }}">{{ $healthStatus['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: #e8f5e9; color: #2e7d32;">
                            <i class="bi bi-bell fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Reminders</div>
                            <div class="fw-bold">{{ $pendingReminders }} pending</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background: #fce4ec; color: #c2185b;">
                            <i class="bi bi-shield-check fs-4"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Risk Assessment</div>
                            <div class="fw-bold {{ $riskStatus['class'] }}">{{ $riskStatus['label'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Pregnancy Timeline -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Pregnancy Journey</h5>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Update Profile</a>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="position-relative">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $progressPercent }}%; background: var(--mc-teal);" aria-valuenow="{{ $pregnancyWeek }}" aria-valuemin="0" aria-valuemax="40"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2 text-muted small">
                            <span>Week 1</span>
                            <span>
                                @if($pregnancyWeek > 0)
                                    Week {{ $pregnancyWeek }} of 40
                                @else
                                    Week 40
                                @endif
                            </span>
                        </div>
                    </div>
                    @if($pregnancyWeek > 0)
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            You are in week {{ $pregnancyWeek }} of your pregnancy. Keep tracking your symptoms and appointments.
                        </div>
                    @else
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Update your profile to track your pregnancy week and receive personalized guidance.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upcoming Tasks -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Health Tasks</h5>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Complete health profile</div>
                                <small class="text-muted">Help us personalize your experience</small>
                            </div>
                            <span class="badge rounded-pill" style="background: var(--mc-teal-light); color: var(--mc-teal);">Recommended</span>
                        </div>
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Schedule first prenatal visit</div>
                                <small class="text-muted">Book with a nearby clinic</small>
                            </div>
                            <span class="badge rounded-pill" style="background: var(--mc-teal-light); color: var(--mc-teal);">Recommended</span>
                        </div>
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">Take daily vitamins</div>
                                <small class="text-muted">Set a reminder for folic acid</small>
                            </div>
                            <span class="badge rounded-pill bg-success">Daily</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent AI Conversations -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent AI Conversations</h5>
                    <a href="{{ route('conversations.create') }}" class="btn btn-sm btn-outline-secondary">New Chat</a>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($recentConversations->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-chat-square-text fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                            <p class="mb-0">No conversations yet. Start by asking the AI assistant a question.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($recentConversations as $conversation)
                                <a href="{{ route('conversations.index') }}" class="list-group-item px-0 py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold">{{ Str::limit($conversation->message, 60) }}</div>
                                            <small class="text-muted">{{ $conversation->created_at->diffForHumans() }}</small>
                                        </div>
                                        <i class="bi bi-chevron-right text-muted"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="d-grid gap-2">
                        <a href="{{ route('appointments.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-calendar-plus me-2"></i> Book Appointment
                        </a>
                        <a href="{{ route('symptoms.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-clipboard-pulse me-2"></i> Log Symptoms
                        </a>
                        <a href="{{ route('health-records.index') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-journal-medical me-2"></i> Health Records
                        </a>
                        <a href="{{ route('conversations.create') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-chat-dots me-2"></i> Ask AI Assistant
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tip of the Day -->
            <div class="card border-0 shadow-sm mb-4" style="background: var(--mc-teal-light);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-lightbulb fs-4 me-2" style="color: var(--mc-teal);"></i>
                        <h6 class="fw-bold mb-0" style="color: var(--mc-teal);">Tip of the Day</h6>
                    </div>
                    <p class="mb-0" style="color: #006666;">
                        {{ $dailyTip }}
                    </p>
                </div>
            </div>

            <!-- Recent Symptoms -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Recent Symptoms</h5>
                    <a href="{{ route('symptoms.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body px-4 pb-4">
                    @if($recentSymptoms->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-clipboard-check fs-1 mb-2 d-block" style="color: var(--mc-teal);"></i>
                            <p class="mb-0 small">No symptoms logged. Great!</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach($recentSymptoms as $symptom)
                                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold small">{{ $symptom->title }}</div>
                                        <small class="text-muted">{{ $symptom->occurred_at->diffForHumans() }}</small>
                                    </div>
                                    <span class="badge rounded-pill
                                        @if($symptom->severity === 'severe') bg-danger
                                        @elseif($symptom->severity === 'moderate') bg-warning text-dark
                                        @else bg-success
                                        @endif">
                                        {{ ucfirst($symptom->severity) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Nearby Clinics -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Nearby Clinics</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-geo-alt fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                        <p class="mb-0">Clinic locations will appear here once location services are enabled.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
