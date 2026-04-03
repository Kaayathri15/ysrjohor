@extends('layouts.components.donor.main-layout')

@section('title', 'My Donations')
@section('description', 'View your donation history and track your contributions')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Donated</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">${{ number_format($donations->where('status', 'completed')->sum('amount'), 2) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-currency-dollar text-primary"></i>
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
            <p class="card-text">Total Donations</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $donations->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-heart text-success"></i>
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
              <h4 class="card-title mb-0 me-2">{{ $donations->where('status', 'completed')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-check text-success"></i>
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
            <p class="card-text">Pending</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $donations->where('status', 'pending')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-clock text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Donations Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div class="card-title mb-0">
      <h5 class="mb-1">Donation History</h5>
      <p class="card-subtitle">All your donations and their status</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('donate-now') }}" class="btn btn-primary">
        <i class="icon-base ti tabler-plus me-1"></i>
        Make New Donation
      </a>
    </div>
  </div>
  <div class="card-body">
    @if($donations->count() > 0)
      <div class="table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Campaign</th>
              <th>Amount</th>
              <th>Payment Method</th>
              <th>Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($donations as $donation)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    @if($donation->campaign->image)
                      <img src="{{ asset('storage/' . $donation->campaign->image) }}" 
                           alt="{{ strip_tags($donation->campaign->title) }}" class="rounded" 
                           style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                      <span class="avatar-initial rounded bg-label-primary">
                        {{ strtoupper(substr(strip_tags($donation->campaign->title), 0, 2)) }}
                      </span>
                    @endif
                  </div>
                  <div>
                    <h6 class="mb-0">{{ strip_tags($donation->campaign->title) }}</h6>
                    <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->description), 50) }}</small>
                  </div>
                </div>
              </td>
              <td>
                <span class="fw-semibold">${{ number_format($donation->amount, 2) }}</span>
              </td>
              <td>
                <div class="d-flex flex-column gap-1">
                  <span class="badge bg-label-info">
                    {{ ucfirst($donation->payment_method ?? 'N/A') }}
                  </span>
                  @if($donation->parent_id)
                    <span class="badge bg-label-primary" style="font-size: 0.7em;">Recurring Charge</span>
                  @endif
                </div>
              </td>
              <td>
                <div>
                  <span class="fw-semibold">{{ $donation->created_at->format('d/m/Y') }}</span>
                  <br>
                  <small class="text-muted">{{ $donation->created_at->format('H:i') }}</small>
                </div>
              </td>
              <td>
                @if($donation->status === 'completed')
                  <span class="badge bg-success">Completed</span>
                @elseif($donation->status === 'pending')
                  <span class="badge bg-warning">Pending</span>
                @elseif($donation->status === 'failed')
                  <span class="badge bg-danger">Failed</span>
                @else
                  <span class="badge bg-secondary">{{ ucfirst($donation->status) }}</span>
                @endif
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="icon-base ti tabler-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('donor.donations.show', $donation) }}">
                      <i class="icon-base ti tabler-eye me-1"></i>
                      View Details
                    </a>
                    @if($donation->status === 'completed')
                      <a class="dropdown-item" href="{{ route('donor.donations.receipt', $donation) }}">
                        <i class="icon-base ti tabler-download me-1"></i>
                        Download Receipt
                      </a>
                    @endif
                  </div>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-4">
        {{ $donations->links() }}
      </div>
    @else
      <div class="text-center py-5">
        <i class="icon-base ti tabler-heart text-muted fs-1 mb-3"></i>
        <h5 class="text-muted">No donations yet</h5>
        <p class="text-muted">Start making a difference by making your first donation!</p>
        <div class="d-flex justify-content-center gap-3">
          <a href="{{ route('donate-now') }}" class="btn btn-primary">
            <i class="icon-base ti tabler-plus me-1"></i>
            Make Donation
          </a>
          <a href="{{ route('campaigns.index') }}" class="btn btn-outline-primary">
            <i class="icon-base ti tabler-search me-1"></i>
            Browse Campaigns
          </a>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
@endpush


