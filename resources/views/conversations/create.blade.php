@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-0">Ask MamaCare AI</h4>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        I can answer general questions about pregnancy symptoms, diet, exercise, appointments, and when to seek care. For emergencies, contact your doctor immediately.
                    </div>

                    <form method="POST" action="{{ route('conversations.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="message" class="form-label fw-bold">Your Question</label>
                            <textarea id="message" class="form-control @error('message') is-invalid @enderror" name="message" rows="4" required placeholder="e.g. What should I eat during pregnancy?">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
                                <i class="bi bi-send me-2"></i> Send Message
                            </button>
                            <a href="{{ route('conversations.index') }}" class="btn btn-outline-secondary">View History</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
