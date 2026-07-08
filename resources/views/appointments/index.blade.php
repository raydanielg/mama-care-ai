@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">My Appointments</h2>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
            <i class="bi bi-plus-lg me-2"></i> Book New
        </a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse($appointments as $appointment)
                    <div class="list-group-item p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold fs-5">{{ $appointment->title }}</div>
                            <div class="text-muted">
                                <i class="bi bi-building me-1"></i> {{ $appointment->clinic_name ?? 'No clinic specified' }}
                            </div>
                            <div class="text-muted small">
                                <i class="bi bi-clock me-1"></i> {{ $appointment->scheduled_at->format('M d, Y \a\t h:i A') }}
                            </div>
                            @if($appointment->notes)
                                <div class="text-muted small mt-1">{{ $appointment->notes }}</div>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="badge rounded-pill mb-2
                                @if($appointment->status === 'scheduled') bg-primary
                                @elseif($appointment->status === 'completed') bg-success
                                @else bg-secondary
                                @endif">
                                {{ ucfirst($appointment->status) }}
                            </span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" onsubmit="return confirm('Cancel this appointment?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                        <p class="mb-0">No appointments yet. <a href="{{ route('appointments.create') }}">Book your first appointment</a>.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
