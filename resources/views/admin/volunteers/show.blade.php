@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Volunteer Details</h4>
    </div>

    <div class="card-body">

        <p><strong>Name:</strong> {{ $volunteer->name }}</p>
        <p><strong>Email:</strong> {{ $volunteer->email }}</p>
        <p><strong>Phone:</strong> {{ $volunteer->phone_no }}</p>
        <p><strong>Availability:</strong> {{ $volunteer->availability }}</p>

        <p><strong>Skills:</strong>
            {{ implode(', ', $volunteer->preference->skills ?? []) }}
        </p>

        <p><strong>Status:</strong>
            <span class="badge bg-info">{{ ucfirst($volunteer->status) }}</span>
        </p>

        <hr>

        <h5>Employment</h5>
        <p>{{ $volunteer->job_title }} - {{ $volunteer->company }}</p>

        <h5>Emergency Contact</h5>
        <p>{{ $volunteer->emergency_name }} ({{ $volunteer->emergency_phone }})</p>

    </div>
</div>
@endsection