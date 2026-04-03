@extends('layouts.components.admin.main-layout')

@section('title', 'Donations Management')
@section('description', 'Manage and track all donations')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Donations</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['total_donations'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-heart text-primary"></i>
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
              <h4 class="card-title mb-0 me-2">{{ $stats['completed_donations'] }}</h4>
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
              <h4 class="card-title mb-0 me-2">{{ $stats['pending_donations'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-clock text-warning"></i>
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
            <p class="card-text">Total Amount</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ \App\Helpers\CurrencyHelper::format($stats['total_amount']) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-currency-ringgit text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Donations Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Donations Management</h5>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.donations.transactions') }}" class="btn btn-outline-primary btn-sm">
        <i class="icon-base ti tabler-receipt me-1"></i>
        Transaction Log
      </a>
      <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#exportModal">
        <i class="icon-base ti tabler-file-export me-1"></i>
        Export
      </button>
    </div>
  </div>
  
  <!-- Filters -->
  <div class="card-body">
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
        <label for="search" class="form-label">Search</label>
        <input type="text" class="form-control" id="search" name="search" 
               value="{{ request('search') }}" placeholder="Search by donor name or email">
      </div>
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All Status</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
          <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
          <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="payment_method" class="form-label">Payment Method</label>
        <select class="form-select" id="payment_method" name="payment_method">
          <option value="">All Methods</option>
          <option value="credit" {{ request('payment_method') == 'credit' ? 'selected' : '' }}>Credit Card</option>
          <option value="offline" {{ request('payment_method') == 'offline' ? 'selected' : '' }}>Offline</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="date_from" class="form-label">From Date</label>
        <input type="date" class="form-control" id="date_from" name="date_from" 
               value="{{ request('date_from') }}">
      </div>
      <div class="col-md-2">
        <label for="date_to" class="form-label">To Date</label>
        <input type="date" class="form-control" id="date_to" name="date_to" 
               value="{{ request('date_to') }}">
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">
          <i class="icon-base ti tabler-search me-1"></i>
          Filter
        </button>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary">
          <i class="icon-base ti tabler-x me-1"></i>
          Clear
        </a>
      </div>
    </form>

    <!-- Donations Table -->
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Receipt #</th>
            <th>Donor</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Payment Method</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($donations as $donation)
          <tr>
            <td>
              <span class="fw-medium">{{ $donation->receipt_number }}</span>
            </td>
            <td>
              @if($donation->donor)
                <div class="d-flex flex-column">
                  <span class="fw-medium">{{ $donation->donor->first_name }} {{ $donation->donor->last_name }}</span>
                  <small class="text-muted">{{ $donation->donor->email }}</small>
                </div>
              @else
                <span class="text-muted">Anonymous</span>
              @endif
            </td>
            <td>
              <span class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</span>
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
              <div class="d-flex align-items-center gap-2">
                <span class="text-capitalize">{{ $donation->payment_method }}</span>
                @if($donation->payment_slip_path)
                  <i class="icon-base ti tabler-file-upload text-success" 
                     title="Payment slip uploaded" 
                     data-bs-toggle="tooltip"></i>
                @endif
                @if($donation->parent_id)
                  <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 0.7em;">Recurring Charge</span>
                @endif
              </div>
            </td>
            <td>
              <div class="d-flex flex-column">
                @if($donation->processed_at)
                  <span>{{ $donation->processed_at->format('d/m/Y') }}</span>
                  <small class="text-muted">{{ $donation->processed_at->format('H:i') }}</small>
                  <small class="text-success" style="font-size: 0.75em;">Payment Date</small>
                @else
                  <span>{{ $donation->created_at->format('d/m/Y') }}</span>
                  <small class="text-muted">{{ $donation->created_at->format('H:i') }}</small>
                  <small class="text-warning" style="font-size: 0.75em;">Creation Date</small>
                @endif
              </div>
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" 
                        data-bs-toggle="dropdown" aria-expanded="false">
                  Actions
                </button>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.donations.show', $donation) }}">
                      <i class="icon-base ti tabler-eye me-2"></i>
                      View Details
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                       data-bs-target="#updateStatusModal" 
                       data-donation-id="{{ $donation->id }}"
                       data-current-status="{{ $donation->status }}">
                      <i class="icon-base ti tabler-edit me-2"></i>
                      Update Status
                    </a>
                  </li>
                </ul>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="icon-base ti tabler-heart-off text-muted mb-2" style="font-size: 2rem;"></i>
                <p class="text-muted mb-0">No donations found</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($donations->hasPages())
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
      <div class="text-muted text-center text-md-start">
        Showing {{ $donations->firstItem() ?? 0 }} to {{ $donations->lastItem() ?? 0 }} of {{ $donations->total() }} entries
      </div>
      <div class="pagination-wrapper">
        <ul class="pagination-list">
          {{-- Previous Page Link --}}
          @if ($donations->onFirstPage())
            <li class="pagination-item disabled">
              <span class="pagination-link">
                <i class="fa fa-angle-left"></i>
              </span>
            </li>
          @else
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donations->previousPageUrl() }}" rel="prev">
                <i class="fa fa-angle-left"></i>
              </a>
            </li>
          @endif

          {{-- Pagination Elements --}}
          @php
            $currentPage = $donations->currentPage();
            $lastPage = $donations->lastPage();
            $start = max($currentPage - 2, 1);
            $end = min($currentPage + 2, $lastPage);
          @endphp

          {{-- First page --}}
          @if($start > 1)
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donations->url(1) }}">1</a>
            </li>
            @if($start > 2)
              <li class="pagination-item disabled">
                <span class="pagination-link">...</span>
              </li>
            @endif
          @endif

          {{-- Page range --}}
          @for($page = $start; $page <= $end; $page++)
            @if ($page == $currentPage)
              <li class="pagination-item active">
                <span class="pagination-link">{{ $page }}</span>
              </li>
            @else
              <li class="pagination-item">
                <a class="pagination-link" href="{{ $donations->url($page) }}">{{ $page }}</a>
              </li>
            @endif
          @endfor

          {{-- Last page --}}
          @if($end < $lastPage)
            @if($end < $lastPage - 1)
              <li class="pagination-item disabled">
                <span class="pagination-link">...</span>
              </li>
            @endif
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donations->url($lastPage) }}">{{ $lastPage }}</a>
            </li>
          @endif

          {{-- Next Page Link --}}
          @if ($donations->hasMorePages())
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donations->nextPageUrl() }}" rel="next">
                <i class="fa fa-angle-right"></i>
              </a>
            </li>
          @else
            <li class="pagination-item disabled">
              <span class="pagination-link">
                <i class="fa fa-angle-right"></i>
              </span>
            </li>
          @endif
        </ul>
      </div>
    </div>
    @endif
  </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Export Donations</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('admin.donations.export') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="export_date_from" class="form-label">From Date</label>
              <input type="date" class="form-control" id="export_date_from" name="date_from">
            </div>
            <div class="col-md-6">
              <label for="export_date_to" class="form-label">To Date</label>
              <input type="date" class="form-control" id="export_date_to" name="date_to">
            </div>
            <div class="col-md-6">
              <label for="export_status" class="form-label">Status</label>
              <select class="form-select" id="export_status" name="status">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="failed">Failed</option>
                <option value="refunded">Refunded</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="export_payment_method" class="form-label">Payment Method</label>
              <select class="form-select" id="export_payment_method" name="payment_method">
                <option value="">All Methods</option>
                <option value="credit">Credit Card</option>
                <option value="offline">Offline</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Format</label>
              <div class="d-flex gap-3">
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="format" id="format_pdf" value="pdf" checked>
                  <label class="form-check-label" for="format_pdf">
                    PDF
                  </label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="radio" name="format" id="format_csv" value="csv">
                  <label class="form-check-label" for="format_csv">
                    Excel (CSV)
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Export</button>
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
      <form id="updateStatusForm" method="POST">
        @csrf
        @method('PUT')
        <div class="modal-body">
          <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <option value="pending">Pending</option>
              <option value="completed">Completed</option>
              <option value="failed">Failed</option>
              <option value="refunded">Refunded</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="admin_notes" class="form-label">Admin Notes</label>
            <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" 
                      placeholder="Add any notes about this donation..."></textarea>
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
@endsection

@push('styles')
<style>
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 50px;
}

.pagination-list {
    display: flex;
    align-items: center;
    gap: 8px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-item {
    display: flex;
    align-items: center;
}

.pagination-link {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 45px;
    height: 45px;
    padding: 0 15px;
    font-family: var(--donatix-font-two, "Nunito", sans-serif);
    font-size: 16px;
    font-weight: 600;
    color: var(--donatix-gray, #797E88);
    background-color: var(--donatix-white, #ffffff);
    border: 2px solid #E5E5E5;
    border-radius: var(--donatix-bdr-radius, 30px);
    text-decoration: none;
    transition: all 500ms ease;
    cursor: pointer;
}

.pagination-link:hover {
    color: var(--donatix-white, #ffffff);
    background-color: var(--donatix-base, #CE1126);
    border-color: var(--donatix-base, #CE1126);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(206, 17, 38, 0.3);
}

.pagination-item.active .pagination-link {
    color: var(--donatix-white, #ffffff);
    background-color: var(--donatix-base, #CE1126);
    border-color: var(--donatix-base, #CE1126);
    box-shadow: 0 4px 15px rgba(206, 17, 38, 0.4);
}

.pagination-item.disabled .pagination-link {
    color: #495057;
    background-color: #F8F8F8;
    border-color: #E5E5E5;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.pagination-item.disabled .pagination-link:hover {
    color: #495057;
    background-color: #F8F8F8;
    border-color: #E5E5E5;
    transform: none;
    box-shadow: none;
}

.pagination-link i {
    font-size: 14px;
    font-weight: 600;
}

/* Create arrows using Unicode characters - single arrow approach */
.pagination-link i.fa-angle-left {
    font-style: normal !important;
    font-size: 0 !important;
}

.pagination-link i.fa-angle-left:before {
    content: "‹" !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    display: inline-block !important;
}

.pagination-link i.fa-angle-right {
    font-style: normal !important;
    font-size: 0 !important;
}

.pagination-link i.fa-angle-right:before {
    content: "›" !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    display: inline-block !important;
}

/* Fallback for when FontAwesome is not loaded */
.pagination-link[rel="prev"]:before {
    content: "‹" !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    display: inline-block !important;
}

.pagination-link[rel="next"]:before {
    content: "›" !important;
    font-size: 16px !important;
    font-weight: 900 !important;
    display: inline-block !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .pagination-link {
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        font-size: 14px;
    }
    
    .pagination-list {
        gap: 5px;
    }
}

@media (max-width: 576px) {
    .pagination-wrapper {
        margin-top: 30px;
    }
    
    .pagination-link {
        min-width: 35px;
        height: 35px;
        padding: 0 10px;
        font-size: 13px;
    }
    
    .pagination-list {
        gap: 3px;
    }
    
    /* Hide page numbers on very small screens, keep only prev/next and current */
    .pagination-item:not(.pagination-item:first-child):not(.pagination-item:last-child):not(.pagination-item.active) .pagination-link {
        display: none;
    }
    
    .pagination-item:not(.pagination-item:first-child):not(.pagination-item:last-child):not(.pagination-item.active) {
        display: none;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const updateStatusModal = document.getElementById('updateStatusModal');
  const updateStatusForm = document.getElementById('updateStatusForm');
  
  updateStatusModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const donationId = button.getAttribute('data-donation-id');
    const currentStatus = button.getAttribute('data-current-status');
    
    updateStatusForm.action = `/admin/donations/${donationId}`;
    updateStatusForm.querySelector('#status').value = currentStatus;
  });
});
</script>
@endpush
