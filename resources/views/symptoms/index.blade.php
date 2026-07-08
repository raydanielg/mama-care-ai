@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">My Symptoms</h2>
        <a href="{{ route('symptoms.create') }}" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
            <i class="bi bi-plus-lg me-2"></i> Log Symptom
        </a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                @forelse($symptoms as $symptom)
                    <div class="list-group-item p-4 d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold fs-5">{{ $symptom->title }}</div>
                            <div class="text-muted small">
                                <i class="bi bi-clock me-1"></i> {{ $symptom->occurred_at->format('M d, Y \a\t h:i A') }}
                            </div>
                            @if($symptom->description)
                                <div class="text-muted mt-2">{{ $symptom->description }}</div>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="badge rounded-pill mb-2
                                @if($symptom->severity === 'severe') bg-danger
                                @elseif($symptom->severity === 'moderate') bg-warning text-dark
                                @else bg-success
                                @endif">
                                {{ ucfirst($symptom->severity) }}
                            </span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('symptoms.edit', $symptom) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST" action="{{ route('symptoms.destroy', $symptom) }}" onsubmit="return confirm('Remove this symptom log?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-clipboard-x fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                        <p class="mb-0">No symptoms logged yet. <a href="{{ route('symptoms.create') }}">Log your first symptom</a>.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
