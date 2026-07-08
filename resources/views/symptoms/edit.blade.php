@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-0">Edit Symptom</h4>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="POST" action="{{ route('symptoms.update', $symptom) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Symptom</label>
                            <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $symptom->title) }}" required>
                            @error('title')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="severity" class="form-label fw-bold">Severity</label>
                            <select id="severity" class="form-select @error('severity') is-invalid @enderror" name="severity" required>
                                <option value="mild" {{ old('severity', $symptom->severity) === 'mild' ? 'selected' : '' }}>Mild</option>
                                <option value="moderate" {{ old('severity', $symptom->severity) === 'moderate' ? 'selected' : '' }}>Moderate</option>
                                <option value="severe" {{ old('severity', $symptom->severity) === 'severe' ? 'selected' : '' }}>Severe</option>
                            </select>
                            @error('severity')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="occurred_at" class="form-label fw-bold">When did it occur?</label>
                            <input id="occurred_at" type="datetime-local" class="form-control @error('occurred_at') is-invalid @enderror" name="occurred_at" value="{{ old('occurred_at', $symptom->occurred_at->format('Y-m-d\TH:i')) }}" required>
                            @error('occurred_at')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea id="description" class="form-control @error('description') is-invalid @enderror" name="description" rows="3">{{ old('description', $symptom->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
                                <i class="bi bi-check-lg me-2"></i> Update Symptom
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
