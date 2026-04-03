@extends('layouts.components.donor.main-layout')

@section('title', 'Donation Details')
@section('description', 'View detailed information about your donation')

@section('content')
<div class="row g-4">
  <!-- Donation Details -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Donation Details</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('donor.donations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to Donations
          </a>
          @if($donation->status === 'completed')
            <a class="btn btn-primary btn-sm" href="{{ route('donor.donations.receipt', $donation) }}">
              <i class="icon-base ti tabler-download me-1"></i>
              Download Receipt
            </a>
          @endif
        </div>
      </div>
      <div class="card-body">
        <div class="row g-4">
          <!-- Basic Information -->
          <div class="col-md-6">
            <h6 class="fw-medium mb-3">Basic Information</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Receipt Number</label>
              <p class="fw-medium">{{ $donation->receipt_number }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Amount</label>
              <p class="fw-medium text-primary fs-5">{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Total Amount</label>
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($donation->total_amount ?? $donation->amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Fee Amount</label>
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($donation->fee_amount ?? 0) }}</p>
            </div>
          </div>

          <!-- Status & Payment -->
          <div class="col-md-6">
            <h6 class="fw-medium mb-3">Status & Payment</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Status</label>
              <div>
                @php
                  $statusConfig = [
                    'pending' => ['class' => 'bg-warning', 'text' => 'Pending'],
                    'completed' => ['class' => 'bg-success', 'text' => 'Completed'],
                    'failed' => ['class' => 'bg-danger', 'text' => 'Failed'],
                    'refunded' => ['class' => 'bg-info', 'text' => 'Refunded']
                  ];
                  $config = $statusConfig[$donation->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($donation->status)];
                @endphp
                <span class="badge {{ $config['class'] }} fs-6">{{ $config['text'] }}</span>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Payment Method</label>
              <p class="fw-medium text-capitalize">{{ $donation->payment_method ?? 'N/A' }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Payment Reference</label>
              <p class="fw-medium">{{ $donation->payment_reference ?? 'N/A' }}</p>
            </div>
            @if($donation->transaction_id)
            <div class="mb-3">
              <label class="form-label text-muted">Transaction ID</label>
              <p class="fw-medium font-monospace">{{ $donation->transaction_id }}</p>
            </div>
            @endif
          </div>

          <!-- Donor Information -->
          <div class="col-12">
            <h6 class="fw-medium mb-3">Donor Information</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Name</label>
                  <p class="fw-medium">{{ $donation->donor?->first_name }} {{ $donation->donor?->last_name }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Email</label>
                  <p class="fw-medium">{{ $donation->donor?->email }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Phone</label>
                  <p class="fw-medium">{{ $donation->donor?->phone ?? 'N/A' }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Anonymous</label>
                  <p class="fw-medium">{{ $donation->is_anonymous ? 'Yes' : 'No' }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Additional Information -->
          <div class="col-12">
            <h6 class="fw-medium mb-3">Additional Information</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Donor Message</label>
                  <p class="fw-medium">{{ $donation->donor_message ?? 'No message' }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Created At</label>
                  <p class="fw-medium">{{ $donation->created_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Processed At</label>
                  <p class="fw-medium">{{ $donation->processed_at ? $donation->processed_at->format('d/m/Y H:i') : 'N/A' }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Fee Recovery</label>
                  <p class="fw-medium">
                    @if($donation->fee_recovery)
                        <span class="badge bg-info">Enabled</span>
                    @else
                        <span class="badge bg-secondary">Disabled</span>
                    @endif
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Right Sidebar (Campaign + Payment History) -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Campaign Information</h5>
      </div>
      <div class="card-body">
        <div class="d-flex align-items-center mb-3">
          @if($donation->campaign->featured_image)
            <img src="{{ asset('storage/' . $donation->campaign->featured_image) }}" 
                 alt="{{ strip_tags($donation->campaign->name) }}" class="rounded me-3" 
                 style="width: 60px; height: 60px; object-fit: cover;">
          @else
            <div class="avatar avatar-lg me-3">
              <span class="avatar-initial rounded bg-label-primary fs-3">
                {{ strtoupper(substr(strip_tags($donation->campaign->name), 0, 2)) }}
              </span>
            </div>
          @endif
          <div>
            <h6 class="mb-1">{{ strip_tags($donation->campaign->name) }}</h6>
            <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->short_description), 60) }}</small>
          </div>
        </div>

        <!-- Campaign Type & Status -->
        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">Type</h6>
              <span class="badge bg-info">{{ ucfirst($donation->campaign->campaign_type ?? 'General') }}</span>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">Status</h6>
              @php
                $statusConfig = [
                  'active' => ['class' => 'bg-success', 'text' => 'Active'],
                  'paused' => ['class' => 'bg-warning', 'text' => 'Paused'],
                  'completed' => ['class' => 'bg-info', 'text' => 'Completed'],
                  'draft' => ['class' => 'bg-secondary', 'text' => 'Draft']
                ];
                $config = $statusConfig[$donation->campaign->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($donation->campaign->status)];
              @endphp
              <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
            </div>
          </div>
        </div>

        <!-- Campaign Dates -->
        <div class="row g-2 mb-3">
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">Start Date</h6>
              <span class="fw-semibold">{{ $donation->campaign->start_date ? $donation->campaign->start_date->format('d/m/Y') : 'N/A' }}</span>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">End Date</h6>
              <span class="fw-semibold">{{ $donation->campaign->end_date ? $donation->campaign->end_date->format('d/m/Y') : 'N/A' }}</span>
            </div>
          </div>
        </div>

        <!-- Campaign Progress -->
        <div class="row g-3 mb-3">
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">Goal</h6>
              <span class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($donation->campaign->goal_amount) }}</span>
            </div>
          </div>
          <div class="col-6">
            <div class="text-center">
              <h6 class="mb-1">Raised</h6>
              <span class="fw-semibold">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($donation->campaign->current_amount) }}</span>
            </div>
          </div>
        </div>

        <div class="progress mb-3" style="height: 8px;">
          <div class="progress-bar" style="width: {{ $donation->campaign->progress_percentage }}%"></div>
        </div>

        <div class="text-center mb-3">
          <span class="text-muted">{{ round($donation->campaign->progress_percentage) }}% funded</span>
        </div>

        <!-- Campaign Description -->
        @if($donation->campaign->description)
        <div class="mb-3">
          <h6 class="mb-2">Description</h6>
          <p class="text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->description), 150) }}</p>
        </div>
        @endif

        <!-- Impact Description -->
        @if($donation->campaign->impact_description)
        <div class="mb-3">
          <h6 class="mb-2">Impact</h6>
          <p class="text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->impact_description), 150) }}</p>
        </div>
        @endif

        <!-- Target Beneficiaries -->
        @if($donation->campaign->target_beneficiaries && count($donation->campaign->target_beneficiaries) > 0)
        <div class="mb-3">
          <h6 class="mb-2">Target Beneficiaries</h6>
          <div class="d-flex flex-wrap gap-1">
            @foreach($donation->campaign->target_beneficiaries as $beneficiary)
              <span class="badge bg-light text-dark">{{ $beneficiary }}</span>
            @endforeach
          </div>
        </div>
        @endif

        <!-- Campaign Flags -->
        <div class="d-flex gap-2 mb-3">
          @if($donation->campaign->is_featured)
            <span class="badge bg-warning">Featured</span>
          @endif
          @if($donation->campaign->is_urgent)
            <span class="badge bg-danger">Urgent</span>
          @endif
        </div>

        <div class="d-grid">
          <a href="{{ route('campaigns.show', $donation->campaign->slug) }}" class="btn btn-outline-primary">
            <i class="icon-base ti tabler-external-link me-1"></i>
            View Campaign
          </a>
        </div>
      </div>
    </div>

    <!-- Payment History (mirrors admin, donor-safe) -->
    <div class="card mt-4">
      <div class="card-header">
        <h5 class="card-title mb-0">Payment History</h5>
      </div>
      <div class="card-body">
        @forelse($payments as $payment)
        <div class="d-flex align-items-start mb-4">
          @php
            $paymentStatusConfig = [
              'pending' => ['class' => 'bg-warning', 'icon' => 'tabler-clock'],
              'completed' => ['class' => 'bg-success', 'icon' => 'tabler-check'],
              'failed' => ['class' => 'bg-danger', 'icon' => 'tabler-x'],
              'cancelled' => ['class' => 'bg-secondary', 'icon' => 'tabler-ban']
            ];
            $config = $paymentStatusConfig[$payment->status] ?? ['class' => 'bg-secondary', 'icon' => 'tabler-help'];
          @endphp
          <div class="avatar flex-shrink-0 me-3">
            <span class="avatar-initial rounded {{ $config['class'] }}">
              <i class="icon-base ti {{ $config['icon'] }}"></i>
            </span>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-1">
              <h6 class="mb-0" style="word-wrap: break-word; overflow-wrap: anywhere; word-break: break-word; max-width: 70%;">
                {{ $payment->reference }}
              </h6>
              <span class="badge {{ $config['class'] }}">{{ ucfirst($payment->status) }}</span>
            </div>
            <p class="text-muted mb-1">{{ \App\Helpers\CurrencyHelper::format($payment->amount) }}</p>
            <small class="text-muted">{{ $payment->created_at->format('d/m/Y H:i') }}</small>
            @if($payment->completed_at)
              <br><small class="text-success">Completed: {{ $payment->completed_at->format('d/m/Y H:i') }}</small>
            @endif
          </div>
        </div>
        @empty
        <div class="text-center py-4">
          <i class="icon-base ti tabler-receipt-off text-muted mb-2" style="font-size: 2rem;"></i>
          <p class="text-muted mb-0">No payment records found</p>
        </div>
        @endforelse
      </div>
    </div>

    
  </div>
</div>
@endsection

@push('scripts')
@endpush


