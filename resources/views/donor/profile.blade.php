@extends('layouts.components.donor.main-layout')

@section('title', 'My Profile')
@section('description', 'View and manage your donor profile')

@section('content')
<div class="row g-4">
  <!-- Profile Information -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Profile Information</h5>
        <a href="{{ route('donor.profile.edit') }}" class="btn btn-sm btn-primary">
          <i class="icon-base ti tabler-edit me-1"></i>
          Edit Profile
        </a>
      </div>
      <div class="card-body">
        <div class="d-flex flex-column align-items-center mb-4">
          <div class="avatar avatar-xl mb-3">
            @if($donor->profile_photo)
              <img src="{{ asset('storage/' . $donor->profile_photo) }}" 
                   alt="Profile Photo" 
                   class="avatar-img rounded">
            @else
              <span class="avatar-initial rounded bg-label-primary fs-2">
                {{ strtoupper(substr($donor->first_name, 0, 1) . substr($donor->last_name, 0, 1)) }}
              </span>
            @endif
          </div>
          <h4 class="mb-1">{{ $donor->first_name }} {{ $donor->last_name }}</h4>
          <p class="text-muted mb-0">{{ $donor->email }}</p>
          @if($donor->is_active)
            <span class="badge bg-success mt-2">Active</span>
          @else
            <span class="badge bg-warning mt-2">Inactive</span>
          @endif
        </div>

        <div class="row g-3">
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-phone text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Phone</h6>
                <small class="text-muted">{{ $donor->phone ?? 'Not provided' }}</small>
              </div>
            </div>
          </div>
          
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-map-pin text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Address</h6>
                <small class="text-muted">
                  @if($donor->address)
                    {{ $donor->address }}<br>
                    {{ $donor->city }}, {{ $donor->state }} {{ $donor->postal_code }}<br>
                    {{ $donor->country }}
                  @else
                    Not provided
                  @endif
                </small>
              </div>
            </div>
          </div>

          @if($donor->date_of_birth)
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-calendar text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Date of Birth</h6>
                <small class="text-muted">{{ \Carbon\Carbon::parse($donor->date_of_birth)->format('d/m/Y') }}</small>
              </div>
            </div>
          </div>
          @endif

          @if($donor->gender)
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-user text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Gender</h6>
                <small class="text-muted">{{ ucfirst($donor->gender) }}</small>
              </div>
            </div>
          </div>
          @endif

          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-clock text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Member Since</h6>
                <small class="text-muted">{{ $donor->created_at->format('d/m/Y') }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Profile Statistics -->
  <div class="col-lg-8">
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div class="card-info">
                <p class="card-text">Total Donated</p>
                <div class="d-flex align-items-end mb-2">
                  <h4 class="card-title mb-0 me-2">${{ number_format($donor->donations()->where('status', 'completed')->sum('amount'), 2) }}</h4>
                </div>
              </div>
              <div class="card-icon">
                <i class="icon-base ti tabler-currency-dollar text-primary"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <div class="card-info">
                <p class="card-text">Donations Made</p>
                <div class="d-flex align-items-end mb-2">
                  <h4 class="card-title mb-0 me-2">{{ $donor->donations()->where('status', 'completed')->count() }}</h4>
                </div>
              </div>
              <div class="card-icon">
                <i class="icon-base ti tabler-heart text-success"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <div class="card-title mb-0">
          <h5 class="mb-1">Recent Activity</h5>
          <p class="card-subtitle">Your latest donations</p>
        </div>
        <a href="{{ route('donor.donations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body">
        @php
          $recent_donations = $donor->donations()
            ->with('campaign')
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        @endphp

        @if($recent_donations->count() > 0)
          <div class="table-responsive">
            <table class="table table-borderless">
              <thead>
                <tr>
                  <th>Campaign</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recent_donations as $donation)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded bg-label-primary">
                          {{ strtoupper(substr(strip_tags($donation->campaign->title), 0, 2)) }}
                        </span>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ strip_tags($donation->campaign->title) }}</h6>
                        <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->description), 50) }}</small>
                      </div>
                    </div>
                  </td>
                  <td><span class="fw-semibold">${{ number_format($donation->amount, 2) }}</span></td>
                  <td>{{ $donation->created_at->format('d/m/Y') }}</td>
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
        @else
          <div class="text-center py-4">
            <i class="icon-base ti tabler-heart text-muted fs-1 mb-3"></i>
            <h5 class="text-muted">No donations yet</h5>
            <p class="text-muted">Start making a difference by making your first donation!</p>
            <a href="{{ route('donate-now') }}" class="btn btn-primary">Make Donation</a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection


