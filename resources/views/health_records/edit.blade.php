@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h4 class="fw-bold mb-0">Edit Health Record</h4>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="POST" action="{{ route('health-records.update', $healthRecord) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="record_type" class="form-label fw-bold">Record Type</label>
                            <select id="record_type" class="form-select @error('record_type') is-invalid @enderror" name="record_type" required>
                                <option value="">Select type...</option>
                                <option value="Weight" {{ old('record_type', $healthRecord->record_type) === 'Weight' ? 'selected' : '' }}>Weight</option>
                                <option value="Blood Pressure" {{ old('record_type', $healthRecord->record_type) === 'Blood Pressure' ? 'selected' : '' }}>Blood Pressure</option>
                                <option value="Blood Sugar" {{ old('record_type', $healthRecord->record_type) === 'Blood Sugar' ? 'selected' : '' }}>Blood Sugar</option>
                                <option value="Temperature" {{ old('record_type', $healthRecord->record_type) === 'Temperature' ? 'selected' : '' }}>Temperature</option>
                                <option value="Heart Rate" {{ old('record_type', $healthRecord->record_type) === 'Heart Rate' ? 'selected' : '' }}>Heart Rate</option>
                                <option value="Other" {{ old('record_type', $healthRecord->record_type) === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('record_type')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="value" class="form-label fw-bold">Value</label>
                                <input id="value" type="number" step="0.01" class="form-control @error('value') is-invalid @enderror" name="value" value="{{ old('value', $healthRecord->value) }}">
                                @error('value')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="unit" class="form-label fw-bold">Unit</label>
                                <input id="unit" type="text" class="form-control @error('unit') is-invalid @enderror" name="unit" value="{{ old('unit', $healthRecord->unit) }}">
                                @error('unit')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="recorded_at" class="form-label fw-bold">Date & Time</label>
                            <input id="recorded_at" type="datetime-local" class="form-control @error('recorded_at') is-invalid @enderror" name="recorded_at" value="{{ old('recorded_at', $healthRecord->recorded_at->format('Y-m-d\TH:i')) }}" required>
                            @error('recorded_at')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">Notes</label>
                            <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes', $healthRecord->notes) }}</textarea>
                            @error('notes')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
                                <i class="bi bi-check-lg me-2"></i> Update Record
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
