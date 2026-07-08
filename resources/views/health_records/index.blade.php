@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">My Health Records</h2>
        <a href="{{ route('health-records.create') }}" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
            <i class="bi bi-plus-lg me-2"></i> Add Record
        </a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Date</th>
                            <th>Notes</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td class="fw-bold">{{ $record->record_type }}</td>
                                <td>{{ $record->value ?? '-' }} {{ $record->unit }}</td>
                                <td>{{ $record->recorded_at->format('M d, Y h:i A') }}</td>
                                <td>{{ Str::limit($record->notes, 50) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('health-records.edit', $record) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('health-records.destroy', $record) }}" class="d-inline" onsubmit="return confirm('Remove this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                                    <p class="mb-0">No health records yet. <a href="{{ route('health-records.create') }}">Add your first record</a>.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
