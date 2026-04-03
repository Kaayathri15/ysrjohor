@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Partner Details</h4>
    </div>

    <div class="card-body">

        <p><strong>Agency:</strong> {{ $partner->agency_name }}</p>
        <p><strong>SSM:</strong> {{ $partner->ssm_number }}</p>
        <p><strong>Contact:</strong> {{ $partner->contact_person }}</p>
        <p><strong>Email:</strong> {{ $partner->contact_email }}</p>

        <hr>

        <h5>Profile</h5>
        <p><strong>Category:</strong> {{ $partner->profile->partnership_category ?? '-' }}</p>
        <p><strong>Services:</strong> {{ implode(', ', $partner->profile->core_services ?? []) }}</p>

        <hr>

        <h5>Documents</h5>

        <a href="{{ asset('storage/' . $partner->documents->profile_document_path) }}" target="_blank">Profile Doc</a><br>
        <a href="{{ asset('storage/' . $partner->documents->ssm_document_path) }}" target="_blank">SSM Doc</a>

    </div>
</div>
@endsection