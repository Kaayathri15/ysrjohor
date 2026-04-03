@extends('layouts.components.admin.main-layout')

@section('title', 'Campaign Details')
@section('description', 'View detailed information about campaign')

@php
  use Illuminate\Support\Str;
@endphp

@section('content')
<div class="row">
  <!-- Campaign Details -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Campaign Details</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to List
          </a>
          <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-primary btn-sm">
            <i class="icon-base ti tabler-edit me-1"></i>
            Edit Campaign
          </a>
          <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
            <i class="icon-base ti tabler-settings me-1"></i>
            Update Status
          </button>
        </div>
      </div>
      <div class="card-body">
        <div class="row g-4">
          <!-- Basic Information -->
          <div class="col-md-6">
            <h6 class="fw-medium mb-3">Basic Information</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Campaign Name</label>
              <p class="fw-medium">{{ $campaign->name }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Campaign Type</label>
              <p class="fw-medium">
                <span class="badge bg-primary">{{ ucfirst($campaign->campaign_type) }}</span>
              </p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Goal Amount</label>
              <p class="fw-medium text-primary fs-5">{{ \App\Helpers\CurrencyHelper::format($campaign->goal_amount) }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Current Amount</label>
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format($campaign->current_amount) }}</p>
            </div>
          </div>

          <!-- Status & Progress -->
          <div class="col-md-6">
            <h6 class="fw-medium mb-3">Status & Progress</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Status</label>
              <div>
                @php
                  $statusConfig = [
                    'draft' => ['class' => 'bg-secondary', 'text' => 'Draft'],
                    'active' => ['class' => 'bg-success', 'text' => 'Active'],
                    'paused' => ['class' => 'bg-warning', 'text' => 'Paused'],
                    'completed' => ['class' => 'bg-info', 'text' => 'Completed']
                  ];
                  $config = $statusConfig[$campaign->status] ?? ['class' => 'bg-secondary', 'text' => ucfirst($campaign->status)];
                @endphp
                <span class="badge {{ $config['class'] }} fs-6">{{ $config['text'] }}</span>
                @if($campaign->is_featured)
                  <span class="badge bg-primary fs-6 ms-1">Featured</span>
                @endif
                @if($campaign->is_urgent)
                  <span class="badge bg-danger fs-6 ms-1">Urgent</span>
                @endif
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Progress</label>
              <p class="fw-medium">{{ $campaign->goal_amount > 0 ? round(($campaign->current_amount / $campaign->goal_amount) * 100, 1) : 0 }}%</p>
              <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-primary" role="progressbar" 
                     style="width: {{ $campaign->goal_amount > 0 ? min(($campaign->current_amount / $campaign->goal_amount) * 100, 100) : 0 }}%">
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Remaining Amount</label>
              <p class="fw-medium">{{ \App\Helpers\CurrencyHelper::format(max(0, $campaign->goal_amount - $campaign->current_amount)) }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Total Donors</label>
              <p class="fw-medium">{{ $campaign->donations()->distinct('donor_id')->count() }}</p>
            </div>
          </div>

          <!-- Campaign Period -->
          <div class="col-12">
            <h6 class="fw-medium mb-3">Campaign Period</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Start Date</label>
                  <p class="fw-medium">{{ $campaign->start_date->format('d/m/Y') }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">End Date</label>
                  <p class="fw-medium">{{ $campaign->end_date->format('d/m/Y') }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Days Remaining</label>
                  <p class="fw-medium">
                    @php
                      $daysLeft = now()->diffInDays($campaign->end_date, false);
                    @endphp
                    @if($daysLeft > 0)
                      {{ $daysLeft }} days
                    @elseif($daysLeft == 0)
                      <span class="text-warning">Last day</span>
                    @else
                      <span class="text-danger">Expired {{ abs($daysLeft) }} days ago</span>
                    @endif
                  </p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Campaign URL</label>
                  <p class="fw-medium">
                    <a href="{{ route('campaigns.admin-preview', $campaign->slug) }}" target="_blank" class="text-decoration-none">
                      /campaigns/{{ $campaign->slug }}
                      <i class="icon-base ti tabler-external-link ms-1"></i>
                    </a>
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Campaign Description -->
          <div class="col-12">
            <h6 class="fw-medium mb-3">Campaign Description</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Short Description</label>
              <p class="fw-medium">{{ $campaign->short_description }}</p>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted">Full Description</label>
              <div class="fw-medium">{!! $campaign->description !!}</div>
            </div>
            @if($campaign->impact_description)
            <div class="mb-3">
              <label class="form-label text-muted">Expected Impact</label>
              <div class="fw-medium">{!! nl2br(e($campaign->impact_description)) !!}</div>
            </div>
            @endif
          </div>

          <!-- Target Beneficiaries -->
          @if($campaign->target_beneficiaries && count($campaign->target_beneficiaries) > 0)
          <div class="col-12">
            <h6 class="fw-medium mb-3">Target Beneficiaries</h6>
            <div class="mb-3">
              <ul class="list-unstyled mb-0">
                @foreach($campaign->target_beneficiaries as $beneficiary)
                  <li class="mb-2">
                    <i class="icon-base ti tabler-users me-2 text-primary"></i>
                    <span class="fw-medium">{{ $beneficiary }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>
          @endif

          <!-- Campaign Images -->
          @if($campaign->featured_image)
          <div class="col-12">
            <h6 class="fw-medium mb-3">Campaign Images</h6>
            <div class="mb-3">
              <label class="form-label text-muted">Featured Image</label>
              <div>
                <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                     alt="{{ $campaign->name }}" 
                     class="img-thumbnail d-block" 
                     style="max-width: 300px;">
              </div>
            </div>
          </div>
          @endif

          <!-- Additional Information -->
          <div class="col-12">
            <h6 class="fw-medium mb-3">Additional Information</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Created At</label>
                  <p class="fw-medium">{{ $campaign->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Last Updated</label>
                  <p class="fw-medium">{{ $campaign->updated_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">Campaign Slug</label>
                  <p class="fw-medium">{{ $campaign->slug }}</p>
                </div>
                <div class="mb-3">
                  <label class="form-label text-muted">Total Donations</label>
                  <p class="fw-medium">{{ $campaign->donations()->count() }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Donations -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Recent Donations</h5>
      </div>
      <div class="card-body">
        @forelse($campaign->donations()->latest()->limit(5)->get() as $donation)
        <div class="d-flex align-items-start mb-4">
          <div class="avatar flex-shrink-0 me-3">
            @php
              $donationStatusConfig = [
                'pending' => ['class' => 'bg-warning', 'icon' => 'tabler-clock'],
                'completed' => ['class' => 'bg-success', 'icon' => 'tabler-check'],
                'failed' => ['class' => 'bg-danger', 'icon' => 'tabler-x'],
                'refunded' => ['class' => 'bg-info', 'icon' => 'tabler-arrow-back']
              ];
              $config = $donationStatusConfig[$donation->status] ?? ['class' => 'bg-secondary', 'icon' => 'tabler-help'];
            @endphp
            <span class="avatar-initial rounded {{ $config['class'] }}">
              <i class="icon-base ti {{ $config['icon'] }}"></i>
            </span>
          </div>
          <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-1">
              <h6 class="mb-0">
                @if($donation->donor)
                  {{ $donation->donor->first_name }} {{ $donation->donor->last_name }}
                @else
                  {{ $donation->first_name ?? 'Anonymous' }} {{ $donation->last_name ?? 'Donor' }}
                @endif
              </h6>
              <span class="badge {{ $config['class'] }}">{{ ucfirst($donation->status) }}</span>
            </div>
            <p class="text-muted mb-1">${{ number_format($donation->amount, 2) }}</p>
            <small class="text-muted">{{ $donation->created_at->format('d/m/Y H:i') }}</small>
            @if($donation->donor_message)
              <br><small class="text-muted fst-italic">"{{ Str::limit($donation->donor_message, 50) }}"</small>
            @endif
          </div>
        </div>
        @empty
        <div class="text-center py-4">
          <i class="icon-base ti tabler-heart-off text-muted mb-2" style="font-size: 2rem;"></i>
          <p class="text-muted mb-0">No donations yet</p>
          <small class="text-muted">This campaign hasn't received any donations yet.</small>
        </div>
        @endforelse

        @if($campaign->donations()->count() > 5)
        <div class="text-center mt-3">
          <a href="{{ route('admin.donations.index', ['search' => $campaign->name]) }}" class="btn btn-outline-primary btn-sm">
            View All Donations
          </a>
        </div>
        @endif
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Quick Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-primary">
            <i class="icon-base ti tabler-edit me-1"></i> Edit Campaign
          </a>
          
          <form action="{{ route('admin.campaigns.toggle-status', $campaign) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-outline-warning w-100">
              @if($campaign->status === 'active')
                <i class="icon-base ti tabler-player-pause me-1"></i> Pause Campaign
              @else
                <i class="icon-base ti tabler-player-play me-1"></i> Activate Campaign
              @endif
            </button>
          </form>

          <a href="{{ route('campaigns.admin-preview', $campaign->slug) }}" target="_blank" class="btn btn-outline-info">
            <i class="icon-base ti tabler-external-link me-1"></i> View Public Page
          </a>

          <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger w-100" 
                    onclick="return confirm('Are you sure you want to delete this campaign? This action cannot be undone.')">
              <i class="icon-base ti tabler-trash me-1"></i> Delete Campaign
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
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
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <option value="draft" {{ $campaign->status == 'draft' ? 'selected' : '' }}>Draft</option>
              <option value="active" {{ $campaign->status == 'active' ? 'selected' : '' }}>Active</option>
              <option value="paused" {{ $campaign->status == 'paused' ? 'selected' : '' }}>Paused</option>
              <option value="completed" {{ $campaign->status == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
          </div>
          <div class="mb-3">
            <div class="form-check form-switch">
              <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" 
                     {{ $campaign->is_featured ? 'checked' : '' }}>
              <label class="form-check-label" for="is_featured">Featured Campaign</label>
            </div>
          </div>
          <div class="mb-3">
            <div class="form-check form-switch">
              <input type="checkbox" class="form-check-input" id="is_urgent" name="is_urgent" value="1" 
                     {{ $campaign->is_urgent ? 'checked' : '' }}>
              <label class="form-check-label" for="is_urgent">Urgent Campaign</label>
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
@endsection