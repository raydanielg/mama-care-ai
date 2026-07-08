@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h4 class="fw-bold mb-0">Conversation</h4>
                    <a href="{{ route('conversations.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="d-flex mb-3 @if($conversation->role === 'assistant') justify-content-start @else justify-content-end @endif">
                        <div class="rounded-4 p-3 @if($conversation->role === 'assistant') bg-light text-dark @else text-white @endif" style="max-width: 80%; @if($conversation->role === 'user') background: var(--mc-teal); @endif">
                            <div class="small fw-bold mb-1">
                                @if($conversation->role === 'assistant')
                                    <i class="bi bi-robot me-1"></i> MamaCare AI
                                @else
                                    <i class="bi bi-person me-1"></i> You
                                @endif
                            </div>
                            <div>{{ $conversation->message }}</div>
                        </div>
                    </div>
                    <div class="text-muted small">
                        <i class="bi bi-clock me-1"></i> {{ $conversation->created_at->format('M d, Y h:i A') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
