@extends('layouts.components.admin.main-layout')

@section('title', 'Donation Details')
@section('description', 'View detailed information about donation')

@section('content')
<div class="row">
  <!-- Donation Details -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Donation Details</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to List
          </a>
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
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($donation->total_amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Fee Amount</label>
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($donation->fee_amount) }}</p>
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
              <p class="fw-medium text-capitalize">{{ $donation->payment_method }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Payment Reference</label>
              <p class="fw-medium">{{ $donation->payment_reference ?? 'N/A' }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Donation Type</label>
              <p class="fw-medium text-capitalize">
                  {{ $donation->type === 'recurring' ? 'Recurring Donation' : 'One-time Donation' }}
              </p>
            </div>
            
            @if($donation->type === 'recurring')
            <div class="p-3 bg-light rounded border mb-3">
                <h6 class="fw-bold mb-2 text-primary">Recurring Details</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <small class="text-muted d-block">Frequency</small>
                        <span class="fw-medium text-capitalize">{{ $donation->recurring_frequency ?? 'N/A' }}</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Status</small>
                        <span class="badge {{ $donation->recurring_status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($donation->recurring_status ?? 'Inactive') }}
                        </span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Recurrence</small>
                        <span>
                            @if($donation->recurring_installments)
                                {{ $donation->current_recurrence ?? 0 }}/{{ $donation->recurring_installments }} times
                            @else
                                Until Cancelled
                            @endif
                        </span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Next Charge</small>
                        <span>
                            {{ $donation->next_recurring_date ? $donation->next_recurring_date->format('d/m/Y') : 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>
            @endif
          </div>

          <!-- Donor Information -->
          @if($donation->donor)
          <div class="col-12">
            <h6 class="fw-medium mb-3">Donor Information</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Name</label>
                  <p class="fw-medium">{{ $donation->donor->first_name }} {{ $donation->donor->last_name }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Email</label>
                  <p class="fw-medium">{{ $donation->donor->email }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Phone</label>
                  <p class="fw-medium">{{ $donation->donor->phone ?? 'N/A' }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Anonymous</label>
                  <p class="fw-medium">{{ $donation->is_anonymous ? 'Yes' : 'No' }}</p>
                </div>
              </div>
            </div>
          </div>
          @endif

          <!-- Campaign Information -->
          @if($donation->campaign)
          <div class="col-12">
            <h6 class="fw-medium mb-3">Campaign Information</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Campaign Name</label>
              <p class="fw-medium">{{ $donation->campaign->name }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Description</label>
              <p class="fw-medium">{{ $donation->campaign->description ?? 'N/A' }}</p>
            </div>
          </div>
          @endif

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
                        <span class="badge bg-label-info">Enabled</span>
                    @else
                        <span class="badge bg-label-secondary">Disabled</span>
                    @endif
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Admin Notes -->
          @if($donation->admin_notes)
          <div class="col-12">
            <h6 class="fw-medium mb-3">Admin Notes</h6>
            <div class="alert alert-info">
              <p class="mb-0">{{ $donation->admin_notes }}</p>
            </div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Right Sidebar Column -->
  <div class="col-lg-4">
    <!-- Actions -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title mb-0">Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          @if($donation->type === 'recurring' && $donation->recurring_status === 'active')
            <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#stopRecurringModal">
              <i class="icon-base ti tabler-ban me-2"></i>
              Stop Recurring
            </button>
          @endif
          
          <form action="{{ route('admin.donations.sync-status', $donation) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-warning w-100">
              <i class="icon-base ti tabler-refresh me-2"></i>
              Sync Status
            </button>
          </form>
          <a href="{{ route('admin.donations.receipt', $donation) }}" class="btn btn-outline-primary w-100 {{ $donation->status !== 'completed' ? 'disabled' : '' }}">
            <i class="icon-base ti tabler-download me-2"></i>
            Download Receipt
          </a>
          <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
            <i class="icon-base ti tabler-edit me-2"></i>
            Update Status
          </button>
        </div>
      </div>
    </div>
    
    <!-- Uploaded Files -->
    @if($donation->payment_slip_path)
    <div class="card mb-4">
      <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0">Uploaded Files</h5>
          <span class="badge bg-success">Payment Slip</span>
        </div>
      </div>
      <div class="card-body">
        @php
          $fileExtension = pathinfo($donation->payment_slip_path, PATHINFO_EXTENSION);
          $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
          $fileName = basename($donation->payment_slip_path);
        @endphp
        
        <div class="d-flex align-items-start mb-3">
          @if($isImage)
            <img src="{{ asset('storage/' . $donation->payment_slip_path) }}" 
                 alt="Payment Slip" 
                 class="img-thumbnail me-3" 
                 style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                 data-bs-toggle="modal" 
                 data-bs-target="#paymentSlipModal"
                 title="Click to view full size">
          @else
            <div class="me-3 d-flex align-items-center justify-content-center bg-light rounded" style="width: 80px; height: 80px;">
              @php
                $iconClass = match(strtolower($fileExtension)) {
                  'pdf' => 'tabler-file-type-pdf text-danger',
                  'doc', 'docx' => 'tabler-file-type-doc text-primary',
                  'txt' => 'tabler-file-type-txt text-info',
                  'rtf' => 'tabler-file-type-rtf text-warning',
                  default => 'tabler-file-type-doc text-secondary'
                };
              @endphp
              <i class="icon-base ti {{ $iconClass }}" style="font-size: 2rem;"></i>
            </div>
          @endif
          
          <div class="flex-grow-1" style="min-width: 0; max-width: calc(100% - 96px);">
            <h6 class="mb-1" style="word-wrap: break-word; word-break: break-all; font-size: 0.875rem; line-height: 1.3; overflow-wrap: anywhere;" title="{{ $fileName }}">{{ $fileName }}</h6>
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-secondary text-uppercase">{{ $fileExtension }}</span>
              <small class="text-muted">{{ $fileExtension }} file</small>
            </div>
            <small class="text-muted">
              Uploaded: {{ $donation->created_at->format('d/m/Y H:i') }}
            </small>
          </div>
        </div>
        
        <div class="d-grid gap-2">
          <button class="btn btn-outline-primary btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#paymentSlipModal">
            <i class="icon-base ti tabler-eye me-2"></i>
            View Payment Slip
          </button>
          <a href="{{ asset('storage/' . $donation->payment_slip_path) }}" 
             class="btn btn-outline-secondary btn-sm" 
             target="_blank"
             download="{{ $fileName }}">
            <i class="icon-base ti tabler-download me-2"></i>
            Download File
          </a>
        </div>
        
        @if($donation->payment_method === 'offline')
        <div class="mt-3 p-2 bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded">
          <div class="d-flex align-items-center">
            <i class="icon-base ti tabler-alert-triangle text-warning me-2"></i>
            <small class="text-warning fw-medium">
              Offline donation - verify payment slip before marking as completed
            </small>
          </div>
        </div>
        @endif
      </div>
    </div>
    @endif

    <!-- Payment History -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Payment History</h5>
      </div>
      <div class="card-body">
        @forelse($payments as $payment)
        <div class="d-flex align-items-start mb-4">
          <div class="avatar flex-shrink-0 me-3">
            @php
              $paymentStatusConfig = [
                'pending' => ['class' => 'bg-warning', 'icon' => 'tabler-clock'],
                'completed' => ['class' => 'bg-success', 'icon' => 'tabler-check'],
                'failed' => ['class' => 'bg-danger', 'icon' => 'tabler-x'],
                'cancelled' => ['class' => 'bg-secondary', 'icon' => 'tabler-ban']
              ];
              $config = $paymentStatusConfig[$payment->status] ?? ['class' => 'bg-secondary', 'icon' => 'tabler-help'];
            @endphp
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
    
  </div> <!-- End Right Sidebar Column -->
</div>

<!-- Stop Recurring Modal -->
<div class="modal fade" id="stopRecurringModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Stop Recurring Donation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.donations.stop-recurring', $donation) }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="alert alert-warning">
            <i class="icon-base ti tabler-alert-triangle me-2"></i>
            This action will cancel the recurring payment schedule with the payment gateway.
          </div>
          <p>Are you sure you want to stop the recurring donation for <strong>{{ $donation->receipt_number }}</strong>?</p>
          
          <div class="mb-3">
              <label class="form-label">Reason (Optional)</label>
              <textarea class="form-control" name="cancel_reason" rows="2" placeholder="Donor requested cancellation..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Stop Recurring</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Donation Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.donations.update', $donation) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <option value="pending" {{ $donation->status == 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="completed" {{ $donation->status == 'completed' ? 'selected' : '' }}>Completed</option>
              <option value="failed" {{ $donation->status == 'failed' ? 'selected' : '' }}>Failed</option>
              <option value="refunded" {{ $donation->status == 'refunded' ? 'selected' : '' }}>Refunded</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="admin_notes" class="form-label">Admin Notes</label>
            <span class="text-muted small">Note: Changing status to "Completed" will automatically update campaign progress and donor statistics.</span>
            <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" 
                      placeholder="Add any notes about this donation...">{{ $donation->admin_notes }}</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Status</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Payment Slip Modal -->
@if($donation->payment_slip_path)
<div class="modal fade" id="paymentSlipModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Payment Slip</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @php
          $fileExtension = pathinfo($donation->payment_slip_path, PATHINFO_EXTENSION);
          $isImage = in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif']);
          $fileName = basename($donation->payment_slip_path);
        @endphp
        
        <div class="text-center mb-3">
          <h6 style="word-wrap: break-word; word-break: break-all; font-size: 1rem; line-height: 1.3; padding: 0 1rem; overflow-wrap: anywhere; max-width: 100%;" title="{{ $fileName }}">{{ $fileName }}</h6>
          <small class="text-muted">{{ strtoupper($fileExtension) }} File</small>
        </div>
        
        @if($isImage)
          <div class="text-center">
            <img src="{{ asset('storage/' . $donation->payment_slip_path) }}" 
                 alt="Payment Slip" 
                 class="img-fluid border rounded"
                 style="max-height: 500px;">
          </div>
        @else
          <div class="text-center py-5">
            @php
              $modalIconClass = match(strtolower($fileExtension)) {
                'pdf' => 'tabler-file-type-pdf text-danger',
                'doc', 'docx' => 'tabler-file-type-doc text-primary',
                'txt' => 'tabler-file-type-txt text-info',
                'rtf' => 'tabler-file-type-rtf text-warning',
                default => 'tabler-file-type-doc text-secondary'
              };
            @endphp
            <i class="icon-base ti {{ $modalIconClass }} mb-3" style="font-size: 4rem;"></i>
            <h5>{{ strtoupper($fileExtension) }} Document</h5>
            <p class="text-muted">This is a {{ strtoupper($fileExtension) }} document that cannot be previewed inline.</p>
            <a href="{{ asset('storage/' . $donation->payment_slip_path) }}" 
               class="btn btn-primary" 
               target="_blank">
              <i class="icon-base ti tabler-download me-2"></i>
              Download File
            </a>
          </div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
        <a href="{{ asset('storage/' . $donation->payment_slip_path) }}" 
           class="btn btn-primary" 
           target="_blank">
          <i class="icon-base ti tabler-download me-2"></i>
          Download
        </a>
      </div>
    </div>
  </div>
</div>
@endif
@endsection
