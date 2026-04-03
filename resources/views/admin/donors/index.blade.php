@extends('layouts.components.admin.main-layout')

@section('title', 'Donors Management')
@section('description', 'Manage and track all donors')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Donors</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['total_donors'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-users text-primary"></i>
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
            <p class="card-text">Active Donors</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['active_donors'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-user-check text-success"></i>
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
            <p class="card-text">Inactive Donors</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['inactive_donors'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-user-x text-warning"></i>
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
              <h4 class="card-title mb-0 me-2">{{ \App\Helpers\CurrencyHelper::format($stats['total_donations_amount']) }}</h4>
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

<!-- Donors Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Donors Management</h5>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-primary btn-sm" onclick="exportDonors()">
        <i class="icon-base ti tabler-download me-1"></i>
        Export
      </button>
    </div>
  </div>
  
  <!-- Filters -->
  <div class="card-body">
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-4">
        <label for="search" class="form-label">Search</label>
        <input type="text" class="form-control" id="search" name="search" 
               value="{{ request('search') }}" placeholder="Search by name, email, or phone">
      </div>
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All Status</option>
          <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
          <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="donation_range" class="form-label">Donation Level</label>
        <select class="form-select" id="donation_range" name="donation_range">
          <option value="">All Levels</option>
          <option value="high" {{ request('donation_range') == 'high' ? 'selected' : '' }}>High Donors</option>
          <option value="medium" {{ request('donation_range') == 'medium' ? 'selected' : '' }}>Medium Donors</option>
          <option value="low" {{ request('donation_range') == 'low' ? 'selected' : '' }}>Low Donors</option>
        </select>
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">
          <i class="icon-base ti tabler-search me-1"></i>
          Filter
        </button>
        <a href="{{ route('admin.donors.index') }}" class="btn btn-outline-secondary">
          <i class="icon-base ti tabler-x me-1"></i>
          Clear
        </a>
      </div>
    </form>

    <!-- Donors Table -->
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Donor</th>
            <th>Contact</th>
            <th>Donations</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($donors as $donor)
          <tr>
            <td>
              <div class="d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-primary">
                    {{ strtoupper(substr($donor->first_name, 0, 1) . substr($donor->last_name, 0, 1)) }}
                  </span>
                </div>
                <div class="d-flex flex-column">
                  <span class="fw-medium">{{ $donor->first_name }} {{ $donor->last_name }}</span>
                  <small class="text-muted">ID: {{ $donor->id }}</small>
                </div>
              </div>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-medium">{{ $donor->email }}</span>
                <small class="text-muted">{{ $donor->phone ?? 'No phone' }}</small>
              </div>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-medium">{{ $donor->total_donations }} total</span>
                <small class="text-success">{{ $donor->completed_donations }} completed</small>
              </div>
            </td>
            <td>
              @php
                $totalAmount = $donor->donations()->where('status', 'completed')->sum('amount');
              @endphp
              <span class="fw-medium text-primary">{{ \App\Helpers\CurrencyHelper::format($totalAmount) }}</span>
            </td>
            <td>
              @if($donor->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-warning">Inactive</span>
              @endif
            </td>
            <td>
              <div class="d-flex flex-column">
                <span>{{ $donor->created_at->format('d/m/Y') }}</span>
                <small class="text-muted">{{ $donor->created_at->diffForHumans() }}</small>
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
                    <a class="dropdown-item" href="{{ route('admin.donors.show', $donor) }}">
                      <i class="icon-base ti tabler-eye me-2"></i>
                      View Details
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.donors.edit', $donor) }}">
                      <i class="icon-base ti tabler-edit me-2"></i>
                      Edit
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="#" onclick="toggleStatus({{ $donor->id }})">
                      <i class="icon-base ti tabler-toggle-left me-2"></i>
                      {{ $donor->is_active ? 'Deactivate' : 'Activate' }}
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
                <i class="icon-base ti tabler-users-off text-muted mb-2" style="font-size: 2rem;"></i>
                <p class="text-muted mb-0">No donors found</p>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($donors->hasPages())
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
      <div class="text-muted text-center text-md-start">
        Showing {{ $donors->firstItem() ?? 0 }} to {{ $donors->lastItem() ?? 0 }} of {{ $donors->total() }} entries
      </div>
      <div class="pagination-wrapper">
        <ul class="pagination-list">
          {{-- Previous Page Link --}}
          @if ($donors->onFirstPage())
            <li class="pagination-item disabled">
              <span class="pagination-link">
                <i class="icon-base ti tabler-chevron-left"></i>
              </span>
            </li>
          @else
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donors->previousPageUrl() }}" rel="prev">
                <i class="icon-base ti tabler-chevron-left"></i>
              </a>
            </li>
          @endif

          {{-- Pagination Elements --}}
          @php
            $currentPage = $donors->currentPage();
            $lastPage = $donors->lastPage();
            $start = max($currentPage - 2, 1);
            $end = min($currentPage + 2, $lastPage);
          @endphp

          {{-- First page --}}
          @if($start > 1)
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donors->url(1) }}">1</a>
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
                <a class="pagination-link" href="{{ $donors->url($page) }}">{{ $page }}</a>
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
              <a class="pagination-link" href="{{ $donors->url($lastPage) }}">{{ $lastPage }}</a>
            </li>
          @endif

          {{-- Next Page Link --}}
          @if ($donors->hasMorePages())
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $donors->nextPageUrl() }}" rel="next">
                <i class="icon-base ti tabler-chevron-right"></i>
              </a>
            </li>
          @else
            <li class="pagination-item disabled">
              <span class="pagination-link">
                <i class="icon-base ti tabler-chevron-right"></i>
              </span>
            </li>
          @endif
        </ul>
      </div>
    </div>
    @endif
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
function toggleStatus(donorId) {
  if (confirm('Are you sure you want to change this donor\'s status?')) {
    fetch(`/admin/donors/${donorId}/toggle-status`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      },
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error updating donor status');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error updating donor status');
    });
  }
}

function exportDonors() {
  // Implement export functionality
  alert('Export functionality will be implemented');
}
</script>
@endpush
