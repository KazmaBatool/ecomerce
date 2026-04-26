@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-envelope"></i> My Messages</h2>
    <a href="/dashboard" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

@if($contacts->count() > 0)
    <div class="row">
        @foreach($contacts as $contact)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="card-subtitle text-muted">Message #{{ $contact->id }}</h6>
                                <small class="text-muted">{{ $contact->created_at->format('M d, Y - H:i') }}</small>
                            </div>
                            <form method="POST" action="/contacts/{{ $contact->id }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('Delete this message?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>

                        <div class="card-text mb-3">
                            <h6>Your Message:</h6>
                            <p class="bg-light p-2 rounded">{{ $contact->message }}</p>
                        </div>

                        @if($contact->reply)
                            <div class="alert alert-success mb-0">
                                <h6 class="alert-heading">
                                    <i class="fas fa-reply"></i> Admin Reply
                                </h6>
                                <p class="mb-0">{{ $contact->reply }}</p>
                                <small class="text-muted d-block mt-2">
                                    Replied: {{ $contact->updated_at->format('M d, Y - H:i') }}
                                </small>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-hourglass-half"></i> Waiting for admin reply...
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-inbox fa-3x text-info mb-3"></i>
        <h5 class="mt-3">No Messages Yet</h5>
        <p class="text-muted">Send a message to the admin from your dashboard.</p>
        <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
    </div>
@endif

@endsection
