@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">AI Conversations</h2>
        <a href="{{ route('conversations.create') }}" class="btn btn-primary" style="background: var(--mc-teal); border: none;">
            <i class="bi bi-plus-lg me-2"></i> New Chat
        </a>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @forelse($conversations as $time => $messages)
                <div class="p-4 border-bottom">
                    <div class="text-muted small mb-3">
                        <i class="bi bi-clock me-1"></i> {{ \Carbon\Carbon::parse($time)->format('M d, Y h:i A') }}
                    </div>
                    @foreach($messages as $message)
                        <div class="d-flex mb-3 @if($message->role === 'assistant') justify-content-start @else justify-content-end @endif">
                            <div class="rounded-4 p-3 @if($message->role === 'assistant') bg-light text-dark @else text-white @endif" style="max-width: 80%; @if($message->role === 'user') background: var(--mc-teal); @endif">
                                <div class="small fw-bold mb-1">
                                    @if($message->role === 'assistant')
                                        <i class="bi bi-robot me-1"></i> MamaCare AI
                                    @else
                                        <i class="bi bi-person me-1"></i> You
                                    @endif
                                </div>
                                <div>{{ $message->message }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-chat-square-text fs-1 mb-3 d-block" style="color: var(--mc-teal);"></i>
                    <p class="mb-0">No conversations yet. <a href="{{ route('conversations.create') }}">Start a new chat</a>.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
