@extends('layouts.components.donor.main-layout')

@section('title', 'My Campaigns')
@section('description', 'Track campaigns you support and discover new ones')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Campaigns Supported</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $supported_campaigns->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-target text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Donated</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">${{ number_format($supported_campaigns->sum('donations_sum_amount'), 2) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-currency-dollar text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Active Campaigns</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $supported_campaigns->where('status', 'active')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-trending-up text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Completed</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $supported_campaigns->where('status', 'completed')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-check text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Supported Campaigns -->
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div class="card-title mb-0">
      <h5 class="mb-1">Campaigns You Support</h5>
      <p class="card-subtitle">Campaigns you have donated to</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('campaigns.index') }}" class="btn btn-outline-primary">
        <i class="icon-base ti tabler-search me-1"></i>
        Browse All Campaigns
      </a>
    </div>
  </div>
  <div class="card-body">
    @if($supported_campaigns->count() > 0)
      <div class="row g-4">
        @foreach($supported_campaigns as $campaign)
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body">
              <div class="d-flex align-items-start mb-3">
                @if($campaign->featured_image)
                  <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                       alt="{{ strip_tags($campaign->title) }}" class="rounded me-3" 
                       style="width: 80px; height: 80px; object-fit: cover;">
                @else
                  <div class="avatar avatar-lg me-3">
                    <span class="avatar-initial rounded bg-label-primary fs-2">
                      {{ strtoupper(substr(strip_tags($campaign->title), 0, 2)) }}
                    </span>
                  </div>
                @endif
                <div class="flex-grow-1">
                  <h6 class="mb-1">{{ strip_tags($campaign->title) }}</h6>
                  <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($campaign->description), 100) }}</p>
                  <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-{{ $campaign->status === 'active' ? 'success' : ($campaign->status === 'completed' ? 'info' : 'secondary') }}">
                      {{ ucfirst($campaign->status) }}
                    </span>
                    <small class="text-muted">
                      <i class="icon-base ti tabler-heart me-1"></i>
                      {{ $campaign->donations_count }} donations
                    </small>
                  </div>
                </div>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-6">
                  <div class="text-center">
                    <h6 class="mb-1">Goal</h6>
                    <span class="fw-semibold">${{ number_format($campaign->goal_amount, 0) }}</span>
                  </div>
                </div>
                <div class="col-6">
                  <div class="text-center">
                    <h6 class="mb-1">Raised</h6>
                    <span class="fw-semibold">${{ number_format($campaign->raised_amount, 0) }}</span>
                  </div>
                </div>
              </div>

              <div class="progress mb-3" style="height: 8px;">
                <div class="progress-bar" style="width: {{ $campaign->progress_percentage }}%"></div>
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">{{ round($campaign->progress_percentage) }}% funded</span>
                <span class="fw-semibold text-primary">${{ number_format($campaign->donations_sum_amount, 2) }} donated</span>
              </div>

              <div class="d-flex gap-2">
                <a href="{{ route('donor.campaigns.show', $campaign) }}" class="btn btn-outline-primary btn-sm flex-grow-1">
                  <i class="icon-base ti tabler-eye me-1"></i>
                  View Details
                </a>
                <a href="{{ route('campaigns.show', $campaign->slug) }}" class="btn btn-primary btn-sm">
                  <i class="icon-base ti tabler-plus me-1"></i>
                  Donate More
                </a>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-4">
        {{ $supported_campaigns->links() }}
      </div>
    @else
      <div class="text-center py-5">
        <i class="icon-base ti tabler-target text-muted fs-1 mb-3"></i>
        <h5 class="text-muted">No campaigns supported yet</h5>
        <p class="text-muted">Start supporting campaigns to see them here!</p>
        <a href="{{ route('campaigns.index') }}" class="btn btn-primary">
          <i class="icon-base ti tabler-search me-1"></i>
          Browse Campaigns
        </a>
      </div>
    @endif
  </div>
</div>

<!-- Suggested Campaigns -->
@if($suggested_campaigns->count() > 0)
<div class="card">
  <div class="card-header">
    <h5 class="card-title mb-0">Suggested Campaigns</h5>
    <p class="card-subtitle">Campaigns you might be interested in</p>
  </div>
  <div class="card-body">
    <div class="row g-4">
      @foreach($suggested_campaigns as $campaign)
      <div class="col-lg-4 col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-start mb-3">
              @if($campaign->featured_image)
                <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                     alt="{{ strip_tags($campaign->title) }}" class="rounded me-3" 
                     style="width: 60px; height: 60px; object-fit: cover;">
              @else
                <div class="avatar avatar-lg me-3">
                  <span class="avatar-initial rounded bg-label-primary">
                    {{ strtoupper(substr(strip_tags($campaign->title), 0, 2)) }}
                  </span>
                </div>
              @endif
              <div class="flex-grow-1">
                <h6 class="mb-1">{{ strip_tags($campaign->title) }}</h6>
                <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($campaign->description), 80) }}</p>
                <span class="badge bg-success">Active</span>
              </div>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-6">
                <div class="text-center">
                  <h6 class="mb-1 small">Goal</h6>
                  <span class="fw-semibold small">${{ number_format($campaign->goal_amount, 0) }}</span>
                </div>
              </div>
              <div class="col-6">
                <div class="text-center">
                  <h6 class="mb-1 small">Raised</h6>
                  <span class="fw-semibold small">${{ number_format($campaign->raised_amount, 0) }}</span>
                </div>
              </div>
            </div>

            <div class="progress mb-3" style="height: 6px;">
              <div class="progress-bar" style="width: {{ $campaign->progress_percentage }}%"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="text-muted small">{{ round($campaign->progress_percentage) }}% funded</span>
            </div>

            <div class="d-grid">
              <a href="{{ route('campaigns.show', $campaign->slug) }}" class="btn btn-primary btn-sm">
                <i class="icon-base ti tabler-heart me-1"></i>
                Support Campaign
              </a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endif
@endsection


