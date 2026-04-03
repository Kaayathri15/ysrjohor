@extends('layouts.components.admin.main-layout')

@section('title', 'Campaigns Management')
@section('description', 'Manage and track all campaigns')

@php
  use Illuminate\Support\Str;
@endphp

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Campaigns</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['total_campaigns'] }}</h4>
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
            <p class="card-text">Active</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['active_campaigns'] }}</h4>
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
            <p class="card-text">Featured</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['featured_campaigns'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-star text-warning"></i>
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
            <p class="card-text">Total Raised</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($stats['total_raised_amount']) }}</h4>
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

<!-- Campaigns Table -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="card-title mb-0">Campaigns Management</h5>
    <div class="d-flex gap-2">
      <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm">
        <i class="icon-base ti tabler-plus me-1"></i>
        Add New Campaign
      </a>
    </div>
  </div>
  
  <!-- Filters -->
  <div class="card-body">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-3">
        <label for="search" class="form-label">Search</label>
        <input type="text" class="form-control" id="search" name="search" 
               value="{{ request('search') }}" placeholder="Search by campaign name">
      </div>
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All Status</option>
          <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
          <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
          <option value="paused" {{ request('status') == 'paused' ? 'selected' : '' }}>Paused</option>
          <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="type" class="form-label">Type</label>
        <select class="form-select" id="type" name="type">
          <option value="">All Types</option>
          <option value="education" {{ request('type') == 'education' ? 'selected' : '' }}>Education</option>
          <option value="healthcare" {{ request('type') == 'healthcare' ? 'selected' : '' }}>Healthcare</option>
          <option value="emergency" {{ request('type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
          <option value="environment" {{ request('type') == 'environment' ? 'selected' : '' }}>Environment</option>
          <option value="community" {{ request('type') == 'community' ? 'selected' : '' }}>Community</option>
        </select>
      </div>
      <div class="col-md-2">
        <label for="featured" class="form-label">Featured</label>
        <select class="form-select" id="featured" name="featured">
          <option value="">All Campaigns</option>
          <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured Only</option>
          <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Non-Featured</option>
        </select>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">
          <i class="icon-base ti tabler-search me-1"></i>
          Filter
        </button>
        <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary">
          <i class="icon-base ti tabler-x me-1"></i>
          Clear
        </a>
      </div>
    </form>

    <!-- Campaigns Table -->
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Image</th>
            <th>Campaign</th>
            <th>Goal Amount</th>
            <th>Raised</th>
            <th>Status</th>
            <th>Type</th>
            <th>End Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($campaigns as $campaign)
          <tr>
            <td>
              @if($campaign->featured_image)
                <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                     alt="{{ $campaign->name }}" 
                     class="rounded" 
                     style="width: 50px; height: 50px; object-fit: cover;">
              @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                     style="width: 50px; height: 50px;">
                  <i class="icon-base ti tabler-photo text-muted"></i>
                </div>
              @endif
            </td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-medium">{{ $campaign->name }}</span>
                @if($campaign->is_featured)
                  <span class="badge bg-warning text-dark me-1" style="width: fit-content;">Featured</span>
                @endif
                @if($campaign->is_urgent)
                  <span class="badge bg-danger me-1" style="width: fit-content;">Urgent</span>
                @endif
                <small class="text-muted">{{ Str::limit($campaign->short_description, 50) }}</small>
              </div>
            </td>
            <td>
              <span class="fw-medium">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($campaign->goal_amount) }}</span>
            </td>
            <td>
              <span class="fw-medium">{{ \App\Helpers\CurrencyHelper::formatNoDecimals($campaign->current_amount) }}</span>
            </td>
            <td>
              @php
                $statusConfig = [
                  'active' => ['class' => 'bg-success', 'text' => 'Active'],
                  'draft' => ['class' => 'bg-secondary', 'text' => 'Draft'],
                  'paused' => ['class' => 'bg-warning', 'text' => 'Paused'],
                  'completed' => ['class' => 'bg-info', 'text' => 'Completed']
                ];
                $config = $statusConfig[$campaign->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($campaign->status)];
              @endphp
              <span class="badge {{ $config['class'] }}">{{ $config['text'] }}</span>
            </td>
            <td>
              <span class="badge bg-primary">{{ ucfirst($campaign->campaign_type) }}</span>
            </td>
            <td>
              <div class="d-flex flex-column">
                <span>{{ $campaign->end_date->format('d/m/Y') }}</span>
                @php
                  $daysRemaining = (int) round(now()->diffInDays($campaign->end_date, false));
                @endphp
                @if($daysRemaining > 0)
                  <small class="text-muted">{{ number_format($daysRemaining) }} days left</small>
                @elseif($daysRemaining == 0)
                  <small class="text-warning">Ends today</small>
                @else
                  <small class="text-danger">Ended {{ abs($daysRemaining) }} day{{ abs($daysRemaining) != 1 ? 's' : '' }} ago</small>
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
                    <a class="dropdown-item" href="{{ route('admin.campaigns.show', $campaign) }}">
                      <i class="icon-base ti tabler-eye me-2"></i>
                      View Details
                    </a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{ route('admin.campaigns.edit', $campaign) }}">
                      <i class="icon-base ti tabler-edit me-2"></i>
                      Edit
                    </a>
                  </li>
                  <li>
                    <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $campaign->id }}">
                      <i class="icon-base ti tabler-settings me-2"></i>
                      Update Status
                    </button>
                  </li>
                  <li>
                    <form action="{{ route('admin.campaigns.toggle-status', $campaign) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="dropdown-item">
                        @if($campaign->status === 'active')
                          <i class="icon-base ti tabler-pause me-2"></i>
                          Quick Pause
                        @else
                          <i class="icon-base ti tabler-play me-2"></i>
                          Quick Activate
                        @endif
                      </button>
                    </form>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item text-danger" 
                              onclick="return confirm('Are you sure you want to delete this campaign?')">
                        <i class="icon-base ti tabler-trash me-2"></i>
                        Delete
                      </button>
                    </form>
                  </li>
                </ul>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4">
              <div class="d-flex flex-column align-items-center">
                <i class="icon-base ti tabler-target-off text-muted mb-2" style="font-size: 2rem;"></i>
                <p class="text-muted mb-0">No campaigns found</p>
                <a href="{{ route('admin.campaigns.create') }}" class="btn btn-primary btn-sm mt-2">
                  <i class="icon-base ti tabler-plus me-1"></i>
                  Create First Campaign
                </a>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Status Update Modals -->
    @foreach($campaigns as $campaign)
    <div class="modal fade" id="updateStatusModal{{ $campaign->id }}" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Update Campaign Status</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('admin.campaigns.update-status', $campaign) }}" method="POST">
            @csrf
            <div class="modal-body">
              <div class="mb-3">
                <label for="status{{ $campaign->id }}" class="form-label">Status</label>
                <select class="form-select" id="status{{ $campaign->id }}" name="status" required>
                  <option value="draft" {{ $campaign->status == 'draft' ? 'selected' : '' }}>Draft</option>
                  <option value="active" {{ $campaign->status == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="paused" {{ $campaign->status == 'paused' ? 'selected' : '' }}>Paused</option>
                  <option value="completed" {{ $campaign->status == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
              </div>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input type="checkbox" class="form-check-input" id="is_featured{{ $campaign->id }}" name="is_featured" value="1" 
                         {{ $campaign->is_featured ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_featured{{ $campaign->id }}">Featured Campaign</label>
                </div>
              </div>
              <div class="mb-3">
                <div class="form-check form-switch">
                  <input type="checkbox" class="form-check-input" id="is_urgent{{ $campaign->id }}" name="is_urgent" value="1" 
                         {{ $campaign->is_urgent ? 'checked' : '' }}>
                  <label class="form-check-label" for="is_urgent{{ $campaign->id }}">Urgent Campaign</label>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Update Campaign</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endforeach

    <!-- Pagination -->
    @if($campaigns->hasPages())
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
      <div class="text-muted text-center text-md-start">
        Showing {{ $campaigns->firstItem() ?? 0 }} to {{ $campaigns->lastItem() ?? 0 }} of {{ $campaigns->total() }} entries
      </div>
      <div class="pagination-wrapper">
        <ul class="pagination-list">
          {{-- Previous Page Link --}}
          @if ($campaigns->onFirstPage())
            <li class="pagination-item disabled">
              <span class="pagination-link">
                <i class="fa fa-angle-left"></i>
              </span>
            </li>
          @else
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $campaigns->previousPageUrl() }}" rel="prev">
                <i class="fa fa-angle-left"></i>
              </a>
            </li>
          @endif

          {{-- Pagination Elements --}}
          @php
            $currentPage = $campaigns->currentPage();
            $lastPage = $campaigns->lastPage();
            $start = max($currentPage - 2, 1);
            $end = min($currentPage + 2, $lastPage);
          @endphp

          {{-- First page --}}
          @if($start > 1)
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $campaigns->url(1) }}">1</a>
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
                <a class="pagination-link" href="{{ $campaigns->url($page) }}">{{ $page }}</a>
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
              <a class="pagination-link" href="{{ $campaigns->url($lastPage) }}">{{ $lastPage }}</a>
            </li>
          @endif

          {{-- Next Page Link --}}
          @if ($campaigns->hasMorePages())
            <li class="pagination-item">
              <a class="pagination-link" href="{{ $campaigns->nextPageUrl() }}" rel="next">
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

.progress {
  background-color: #f1f1f4;
}

.badge {
  font-size: 0.75rem;
}
</style>
@endpush