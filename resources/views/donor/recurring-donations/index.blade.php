@extends('layouts.components.donor.main-layout')

@section('title', 'My Subscriptions')
@section('description', 'Manage your recurring donation subscriptions')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-4 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Active Subscriptions</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $donations->where('recurring_status', 'active')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-repeat text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Cancelled</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $donations->where('recurring_status', 'cancelled')->count() }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-ban text-danger"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recurring Donations Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div class="card-title mb-0">
      <h5 class="mb-1">Subscription History</h5>
      <p class="card-subtitle">All your recurring plans</p>
    </div>
    <div class="d-flex gap-2">
      <a href="{{ route('donate-now') }}" class="btn btn-primary">
        <i class="icon-base ti tabler-plus me-1"></i>
        New Subscription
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
              <th>Amount (Cycle)</th>
              <th>Frequency</th>
              <th>Status</th>
              <th>Start Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($donations as $donation)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    @if(isset($donation->campaign->image) && $donation->campaign->image)
                      <img src="{{ asset('storage/' . $donation->campaign->image) }}" 
                           alt="{{ strip_tags($donation->campaign->title ?? 'General') }}" class="rounded" 
                           style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                      <span class="avatar-initial rounded bg-label-primary">
                        {{ strtoupper(substr(strip_tags($donation->campaign->title ?? 'General Fund'), 0, 2)) }}
                      </span>
                    @endif
                  </div>
                  <div>
                    <h6 class="mb-0">{{ strip_tags($donation->campaign->title ?? 'General Fund') }}</h6>
                  </div>
                </div>
              </td>
              <td>
                <span class="fw-semibold">{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</span>
              </td>
              <td>
                <span class="text-capitalize">{{ $donation->recurring_frequency }}</span>
              </td>
              <td>
                @if($donation->recurring_status === 'active')
                  <span class="badge bg-success">Active</span>
                @elseif($donation->recurring_status === 'cancelled')
                  <span class="badge bg-danger">Cancelled</span>
                @elseif($donation->recurring_status === 'completed')
                    <span class="badge bg-secondary">Completed</span>
                @else
                  <span class="badge bg-warning">{{ ucfirst($donation->recurring_status) }}</span>
                @endif
              </td>
              <td>
                  {{ $donation->created_at->format('d M Y') }}
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="icon-base ti tabler-dots-vertical"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('donor.recurring-donations.show', $donation->id) }}">
                      <i class="icon-base ti tabler-eye me-1"></i>
                      View Details
                    </a>
                    @if($donation->recurring_status === 'active')
                        <form action="{{ route('donor.recurring-donations.stop', $donation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this subscription?');">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="icon-base ti tabler-ban me-1"></i>
                                Cancel Subscription
                            </button>
                        </form>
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
        <i class="icon-base ti tabler-repeat text-muted fs-1 mb-3"></i>
        <h5 class="text-muted">No subscriptions yet</h5>
        <div class="d-flex justify-content-center gap-3 mt-3">
          <a href="{{ route('donate-now') }}" class="btn btn-primary">
            <i class="icon-base ti tabler-plus me-1"></i>
            Start a Subscription
          </a>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
