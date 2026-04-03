@extends('layouts.components.admin.main-layout')

@section('title', 'Donor Details')
@section('description', 'View detailed information about donor')

@section('content')
<div class="row">
  <!-- Donor Information -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Donor Information</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.donors.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to List
          </a>
          <a href="{{ route('admin.donors.edit', $donor) }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-edit me-1"></i>
            Edit
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="d-flex flex-column align-items-center mb-4">
          <div class="avatar avatar-xl mb-3">
            <span class="avatar-initial rounded bg-label-primary fs-2">
              {{ strtoupper(substr($donor->first_name, 0, 1) . substr($donor->last_name, 0, 1)) }}
            </span>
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
            <label class="form-label text-muted">Email</label>
            <p class="fw-medium">{{ $donor->email }}</p>
          </div>
          <div class="col-12">
            <label class="form-label text-muted">Phone</label>
            <p class="fw-medium">{{ $donor->phone ?? 'Not provided' }}</p>
          </div>
          @if($donor->address)
          <div class="col-12">
            <label class="form-label text-muted">Address</label>
            <p class="fw-medium">{{ $donor->address }}</p>
          </div>
          @endif
          @if($donor->city || $donor->state)
          <div class="col-12">
            <label class="form-label text-muted">Location</label>
            <p class="fw-medium">
              @if($donor->city && $donor->state)
                {{ $donor->city }}, {{ $donor->state }}
              @elseif($donor->city)
                {{ $donor->city }}
              @elseif($donor->state)
                {{ $donor->state }}
              @endif
              @if($donor->postal_code)
                {{ $donor->postal_code }}
              @endif
            </p>
          </div>
          @endif
          @if($donor->country)
          <div class="col-12">
            <label class="form-label text-muted">Country</label>
            <p class="fw-medium">{{ $donor->country }}</p>
          </div>
          @endif
          <div class="col-12">
            <label class="form-label text-muted">Member Since</label>
            <p class="fw-medium">{{ $donor->created_at->format('d/m/Y') }}</p>
          </div>
          @if($donor->notes)
          <div class="col-12">
            <label class="form-label text-muted">Notes</label>
            <p class="fw-medium">{{ $donor->notes }}</p>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Donation Statistics & History -->
  <div class="col-lg-8">
    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card">
          <div class="card-body text-center">
            <div class="avatar avatar-sm mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="icon-base ti tabler-heart"></i>
              </span>
            </div>
            <h4 class="mb-1">{{ $donor->total_donations }}</h4>
            <p class="text-muted mb-0">Total Donations</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <div class="card-body text-center">
            <div class="avatar avatar-sm mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-success">
                <i class="icon-base ti tabler-check"></i>
              </span>
            </div>
            <h4 class="mb-1">{{ $donor->completed_donations }}</h4>
            <p class="text-muted mb-0">Completed</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <div class="card-body text-center">
            <div class="avatar avatar-sm mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-info">
                <i class="icon-base ti tabler-currency-dollar"></i>
              </span>
            </div>
            <h4 class="mb-1">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($donationStats['total_amount']) }}</h4>
            <p class="text-muted mb-0">Total Amount</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card">
          <div class="card-body text-center">
            <div class="avatar avatar-sm mx-auto mb-2">
              <span class="avatar-initial rounded bg-label-warning">
                <i class="icon-base ti tabler-trending-up"></i>
              </span>
            </div>
            <h4 class="mb-1">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($donationStats['average_amount']) }}</h4>
            <p class="text-muted mb-0">Average</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation History -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Donation History</h5>
      </div>
      <div class="card-body">
        @if($donations->count() > 0)
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Receipt #</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Campaign</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($donations as $donation)
              <tr>
                <td>
                  <span class="fw-medium">{{ $donation->receipt_number }}</span>
                </td>
                <td>
                  <span class="fw-medium text-primary">{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</span>
                </td>
                <td>
                  @php
                    $statusConfig = [
                      'pending' => ['class' => 'bg-warning', 'text' => 'Pending'],
                      'completed' => ['class' => 'bg-success', 'text' => 'Completed'],
                      'failed' => ['class' => 'bg-danger', 'text' => 'Failed'],
                      'refunded' => ['class' => 'bg-info', 'text' => 'Refunded']
                    ];
                    $config = $statusConfig[$donation->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($donation->status)];
                  @endphp
                  <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
                </td>
                <td>
                  @if($donation->campaign)
                    <span class="fw-medium">{{ $donation->campaign->name }}</span>
                  @else
                    <span class="text-muted">General</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex flex-column">
                    @if($donation->donation_type === 'recurring')
                      <span>{{ $donation->recurring_start_date ? $donation->recurring_start_date->format('d/m/Y') : $donation->created_at->format('d/m/Y') }}</span>
                      <small class="text-info" style="font-size: 0.75em;">Subscription Start</small>
                    @elseif($donation->processed_at)
                      <span>{{ $donation->processed_at->format('d/m/Y') }}</span>
                      <small class="text-muted">{{ $donation->processed_at->format('H:i') }}</small>
                      <small class="text-success" style="font-size: 0.75em;">Payment Date</small>
                    @else
                      <span>{{ $donation->created_at->format('d/m/Y') }}</span>
                      <small class="text-muted">{{ $donation->created_at->format('H:i') }}</small>
                      <small class="text-warning" style="font-size: 0.75em;">Created At</small>
                    @endif
                  </div>
                </td>
                <td>
                  <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-sm btn-outline-primary">
                    <i class="icon-base ti tabler-eye"></i>
                  </a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if($donations->hasPages())
        <div class="d-flex justify-content-center mt-4">
          {{ $donations->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-4">
          <i class="icon-base ti tabler-heart-off text-muted mb-2" style="font-size: 2rem;"></i>
          <p class="text-muted mb-0">No donations found for this donor</p>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
