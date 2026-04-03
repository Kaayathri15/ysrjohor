@extends('layouts.components.donor.main-layout')

@section('title', 'Campaign Details')
@section('description', 'View detailed information about this campaign')

@section('content')
<div class="row g-4">
  <!-- Campaign Information -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ strip_tags($campaign->title) }}</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('donor.campaigns.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to Campaigns
          </a>
          <a href="{{ route('campaigns.show', $campaign->slug) }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-plus me-1"></i>
            Donate More
          </a>
        </div>
      </div>
      <div class="card-body">
        @if($campaign->featured_image)
          <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
               alt="{{ strip_tags($campaign->title) }}" class="img-fluid rounded mb-4"
               style="width: 100%; height: 300px; object-fit: cover;">
        @endif

        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-target text-primary me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Goal Amount</h6>
                <span class="fw-semibold fs-4">${{ number_format($campaign->goal_amount, 2) }}</span>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-currency-dollar text-success me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Amount Raised</h6>
                <span class="fw-semibold fs-4">${{ number_format($campaign->raised_amount, 2) }}</span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-percentage text-info me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Progress</h6>
                <span class="fw-semibold fs-4">{{ round($campaign->progress_percentage) }}%</span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-calendar text-warning me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Status</h6>
                <span class="badge bg-{{ $campaign->status === 'active' ? 'success' : ($campaign->status === 'completed' ? 'info' : 'secondary') }} fs-6">
                  {{ ucfirst($campaign->status) }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <div class="progress mb-4" style="height: 12px;">
          <div class="progress-bar" style="width: {{ $campaign->progress_percentage }}%"></div>
        </div>

        <div class="mb-4">
          <h6 class="mb-3">Campaign Description</h6>
          <div class="text-muted">
            {!! nl2br(e($campaign->description)) !!}
          </div>
        </div>

        @if($campaign->end_date)
        <div class="alert alert-info">
          <i class="icon-base ti tabler-clock me-1"></i>
          <strong>Campaign Deadline:</strong> {{ $campaign->end_date->format('d/m/Y H:i') }}
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Your Donations to This Campaign -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Your Donations</h5>
      </div>
      <div class="card-body">
        @if($donor_donations->count() > 0)
          <div class="text-center mb-3">
            <h4 class="text-primary">${{ number_format($total_donated, 2) }}</h4>
            <p class="text-muted mb-0">Total donated to this campaign</p>
          </div>

          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($donor_donations as $donation)
                <tr>
                  <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                  <td>${{ number_format($donation->amount, 2) }}</td>
                  <td>
                    @if($donation->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @elseif($donation->status === 'pending')
                      <span class="badge bg-warning">Pending</span>
                    @else
                      <span class="badge bg-danger">Failed</span>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="d-grid mt-3">
            <a href="{{ route('donor.donations.index') }}" class="btn btn-outline-primary btn-sm">
              <i class="icon-base ti tabler-list me-1"></i>
              View All Donations
            </a>
          </div>
        @else
          <div class="text-center py-4">
            <i class="icon-base ti tabler-heart text-muted fs-1 mb-3"></i>
            <h6 class="text-muted">No donations yet</h6>
            <p class="text-muted small">You haven't donated to this campaign yet</p>
            <a href="{{ route('campaigns.show', $campaign->slug) }}" class="btn btn-primary btn-sm">
              <i class="icon-base ti tabler-plus me-1"></i>
              Make First Donation
            </a>
          </div>
        @endif
      </div>
    </div>

    <!-- Campaign Impact -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Campaign Impact</h5>
      </div>
      <div class="card-body">
        <div class="row g-3 text-center">
          <div class="col-6">
            <div class="border-end">
              <h6 class="mb-1">{{ $campaign->donations()->count() }}</h6>
              <small class="text-muted">Total Donations</small>
            </div>
          </div>
          <div class="col-6">
            <h6 class="mb-1">{{ $campaign->donors()->count() }}</h6>
            <small class="text-muted">Supporters</small>
          </div>
        </div>

        <div class="d-grid mt-3">
          <a href="{{ route('campaigns.show', $campaign->slug) }}" class="btn btn-primary">
            <i class="icon-base ti tabler-external-link me-1"></i>
            View Full Campaign
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection