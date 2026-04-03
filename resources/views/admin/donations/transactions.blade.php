@extends('layouts.components.admin.main-layout')

@section('title', 'Transaction Log')
@section('description', 'View all payment transactions')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Transactions</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['total_transactions'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-receipt text-primary"></i>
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
              <h4 class="card-title mb-0 me-2">{{ $stats['completed_transactions'] }}</h4>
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
              <h4 class="card-title mb-0 me-2">{{ $stats['pending_transactions'] }}</h4>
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

<!-- Transactions Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Transaction Log</h5>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="icon-base ti tabler-heart me-1"></i>
        View Donations
      </a>
    </div>
  </div>
  
  <!-- Filters -->
  <div class="card-body">
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
        <label for="search" class="form-label">Search</label>
        <input type="text" class="form-control" id="search" name="search" 
               value="{{ request('search') }}" placeholder="Search by name, email, or reference">
      </div>
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All Status</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
          <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
          <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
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
        <a href="{{ route('admin.donations.transactions') }}" class="btn btn-outline-secondary">
          <i class="icon-base ti tabler-x me-1"></i>
          Clear
        </a>
      </div>
    </form>

    <!-- Transactions Table -->
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Payment Method</th>
            <th>Transaction ID</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $transaction)
          <tr>
            <td>
              <span class="fw-medium">{{ $transaction->reference }}</span>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-medium">{{ $transaction->customer_name }}</span>
                <small class="text-muted">{{ $transaction->customer_email }}</small>
              </div>
            </td>
            <td>
              <span class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($transaction->amount) }}</span>
            </td>
            <td>
              @php
                $statusConfig = [
                  'pending' => ['class' => 'bg-warning', 'text' => 'Pending'],
                  'completed' => ['class' => 'bg-success', 'text' => 'Completed'],
                  'failed' => ['class' => 'bg-danger', 'text' => 'Failed'],
                  'cancelled' => ['class' => 'bg-secondary', 'text' => 'Cancelled']
                ];
                $config = $statusConfig[$transaction->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($transaction->status)];
              @endphp
              <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
            </td>
            <td>
              <span class="text-capitalize">{{ $transaction->payment_method }}</span>
            </td>
            <td>
              <span class="text-muted">{{ $transaction->transaction_id ?? 'N/A' }}</span>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span>{{ $transaction->created_at->format('d/m/Y') }}</span>
                <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
                @if($transaction->completed_at)
                  <small class="text-success">Completed: {{ $transaction->completed_at->format('d/m/Y H:i') }}</small>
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
                    <a class="dropdown-item" href="#" data-bs-toggle="modal" 
                       data-bs-target="#transactionDetailsModal" 
                       data-transaction='@json($transaction)'>
                      <i class="icon-base ti tabler-eye me-2"></i>
                      View Details
                    </a>
                  </li>
                  @if($transaction->donation)
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.donations.show', $transaction->donation) }}">
                      <i class="icon-base ti tabler-heart me-2"></i>
                      View Donation
                    </a>
                  </li>
                  @endif
                </ul>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="icon-base ti tabler-receipt-off text-muted mb-2" style="font-size: 2rem;"></i>
                <p class="text-muted mb-0">No transactions found</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
      <div class="text-muted text-center text-md-start">
        Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries
      </div>
      <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm mb-0">
          {{-- Previous Page Link --}}
          @if ($transactions->onFirstPage())
            <li class="page-item disabled">
              <span class="page-link">
                <i class="icon-base ti tabler-chevron-left"></i>
              </span>
            </li>
          @else
            <li class="page-item">
              <a class="page-link" href="{{ $transactions->previousPageUrl() }}" rel="prev">
                <i class="icon-base ti tabler-chevron-left"></i>
              </a>
            </li>
          @endif

          {{-- Pagination Elements --}}
          @php
            $currentPage = $transactions->currentPage();
            $lastPage = $transactions->lastPage();
            $start = max($currentPage - 2, 1);
            $end = min($currentPage + 2, $lastPage);
          @endphp

          {{-- First page --}}
          @if($start > 1)
            <li class="page-item">
              <a class="page-link" href="{{ $transactions->url(1) }}">1</a>
            </li>
            @if($start > 2)
              <li class="page-item disabled">
                <span class="page-link">...</span>
              </li>
            @endif
          @endif

          {{-- Page range --}}
          @for($page = $start; $page <= $end; $page++)
            @if ($page == $currentPage)
              <li class="page-item active">
                <span class="page-link">{{ $page }}</span>
              </li>
            @else
              <li class="page-item">
                <a class="page-link" href="{{ $transactions->url($page) }}">{{ $page }}</a>
              </li>
            @endif
          @endfor

          {{-- Last page --}}
          @if($end < $lastPage)
            @if($end < $lastPage - 1)
              <li class="page-item disabled">
                <span class="page-link">...</span>
              </li>
            @endif
            <li class="page-item">
              <a class="page-link" href="{{ $transactions->url($lastPage) }}">{{ $lastPage }}</a>
            </li>
          @endif

          {{-- Next Page Link --}}
          @if ($transactions->hasMorePages())
            <li class="page-item">
              <a class="page-link" href="{{ $transactions->nextPageUrl() }}" rel="next">
                <i class="icon-base ti tabler-chevron-right"></i>
              </a>
            </li>
          @else
            <li class="page-item disabled">
              <span class="page-link">
                <i class="icon-base ti tabler-chevron-right"></i>
              </span>
            </li>
          @endif
        </ul>
      </nav>
    </div>
    @endif
  </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Transaction Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="transactionDetailsContent">
        <!-- Content will be populated by JavaScript -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
.pagination .page-link {
  border: 1px solid #d9dee3;
  color: #495057;
  padding: 0.5rem 0.75rem;
  font-size: 0.875rem;
  transition: all 0.2s ease;
}

.pagination .page-link:hover {
  background-color: #f5f5f9;
  border-color: #696cff;
  color: #696cff;
}

.pagination .page-item.active .page-link {
  background-color: #696cff;
  border-color: #696cff;
  color: #fff;
}

.pagination .page-item.disabled .page-link {
  background-color: #f5f5f9;
  border-color: #d9dee3;
  color: #495057;
}

.pagination .page-link i {
  font-size: 0.75rem;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const transactionDetailsModal = document.getElementById('transactionDetailsModal');
  
  transactionDetailsModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    const transaction = JSON.parse(button.getAttribute('data-transaction'));
    const content = document.getElementById('transactionDetailsContent');
    
    const statusConfig = {
      'pending': { class: 'bg-warning', text: 'Pending' },
      'completed': { class: 'bg-success', text: 'Completed' },
      'failed': { class: 'bg-danger', text: 'Failed' },
      'cancelled': { class: 'bg-secondary', text: 'Cancelled' }
    };
    
    const config = statusConfig[transaction.status] || { class: 'bg-secondary', text: transaction.status };
    
    content.innerHTML = `
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label text-muted">Reference</label>
          <p class="fw-medium">${transaction.reference}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Status</label>
          <p><span class="badge ${config.class}">${config.text}</span></p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Customer Name</label>
          <p class="fw-medium">${transaction.customer_name}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Customer Email</label>
          <p class="fw-medium">${transaction.customer_email}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Amount</label>
          <p class="fw-medium text-primary fs-5">RM ${parseFloat(transaction.amount).toFixed(2)}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Payment Method</label>
          <p class="fw-medium text-capitalize">${transaction.payment_method}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Transaction ID</label>
          <p class="fw-medium">${transaction.transaction_id || 'N/A'}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Customer Phone</label>
          <p class="fw-medium">${transaction.customer_phone || 'N/A'}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Created At</label>
          <p class="fw-medium">${new Date(transaction.created_at).toLocaleString('en-MY', { hour12: false })}</p>
        </div>
        <div class="col-md-6">
          <label class="form-label text-muted">Completed At</label>
          <p class="fw-medium">${transaction.completed_at ? new Date(transaction.completed_at).toLocaleString('en-MY', { hour12: false }) : 'N/A'}</p>
        </div>
        ${transaction.response_data ? `
        <div class="col-12">
          <label class="form-label text-muted">Response Data</label>
          <pre class="bg-light p-3 rounded"><code>${JSON.stringify(transaction.response_data, null, 2)}</code></pre>
        </div>
        ` : ''}
      </div>
    `;
  });
});
</script>
@endpush
