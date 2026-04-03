@extends('layouts.components.donor.main-layout')

@section('title', 'Reports')
@section('description', 'View your donation reports and impact')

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
              <h4 class="card-title mb-0 me-2">${{ number_format($stats['total_donated'], 2) }}</h4>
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
              <h4 class="card-title mb-0 me-2">{{ $stats['donation_count'] }}</h4>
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
            <p class="card-text">Campaigns Supported</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['campaigns_supported'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-target text-info"></i>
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
            <p class="card-text">Average Donation</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">${{ number_format($stats['total_donated'] / max($stats['donation_count'], 1), 2) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-chart-bar text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Monthly Donation Chart -->
@if($monthly_donations->count() > 0)
<div class="row g-4 mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Monthly Donation History</h5>
        <p class="card-subtitle">Your donation activity this year</p>
      </div>
      <div class="card-body">
        <div id="monthlyDonationsChart" style="height: 300px;"></div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Top Campaigns -->
@if($top_campaigns->count() > 0)
<div class="row g-4 mb-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Top Campaigns by Donation Amount</h5>
        <p class="card-subtitle">Campaigns you've supported the most</p>
      </div>
      <div class="card-body">
        <div class="row g-4">
          @foreach($top_campaigns as $campaign)
          <div class="col-lg-6">
            <div class="card h-100">
              <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                  @if($campaign->featured_image)
                    <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                         alt="{{ strip_tags($campaign->title) }}" class="rounded me-3" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                  @else
                    <div class="avatar avatar-lg me-3">
                      <span class="avatar-initial rounded bg-label-primary fs-2">
                        {{ strtoupper(substr(strip_tags($campaign->title), 0, 2)) }}
                      </span>
                    </div>
                  @endif
                  <div class="flex-grow-1">
                    <h6 class="mb-1">{{ strip_tags($campaign->title) }}</h6>
                    <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($campaign->description), 100) }}</p>
                    <div class="d-flex align-items-center gap-3">
                      <span class="badge bg-{{ $campaign->status === 'active' ? 'success' : ($campaign->status === 'completed' ? 'info' : 'secondary') }}">
                        {{ ucfirst($campaign->status) }}
                      </span>
                      <span class="fw-semibold text-primary">${{ number_format($campaign->donations_sum_amount, 2) }} donated</span>
                    </div>
                  </div>
                </div>

                <div class="row g-2 mb-3">
                  <div class="col-6">
                    <div class="text-center">
                      <h6 class="mb-1 small">Goal</h6>
                      <span class="fw-semibold small">${{ number_format($campaign->goal_amount, 0) }}</span>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="text-center">
                      <h6 class="mb-1 small">Raised</h6>
                      <span class="fw-semibold small">${{ number_format($campaign->raised_amount, 0) }}</span>
                    </div>
                  </div>
                </div>

                <div class="progress mb-3" style="height: 6px;">
                  <div class="progress-bar" style="width: {{ $campaign->progress_percentage }}%"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted small">{{ round($campaign->progress_percentage) }}% funded</span>
                  <a href="{{ route('donor.campaigns.show', $campaign) }}" class="btn btn-sm btn-outline-primary">
                    <i class="icon-base ti tabler-eye me-1"></i>
                    View Details
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Donation History -->
<div class="row g-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title mb-0">
          <h5 class="mb-1">Recent Donation History</h5>
          <p class="card-subtitle">Your latest donations</p>
        </div>
        <a href="{{ route('donor.donations.index') }}" class="btn btn-outline-primary">
          <i class="icon-base ti tabler-list me-1"></i>
          View All Donations
        </a>
      </div>
      <div class="card-body">
        @if($donation_history->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Campaign</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($donation_history as $donation)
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
                    <a href="{{ route('donor.donations.show', $donation) }}" class="btn btn-sm btn-outline-primary">
                      <i class="icon-base ti tabler-eye me-1"></i>
                      View Details
                    </a>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="d-flex justify-content-center mt-4">
            {{ $donation_history->links() }}
          </div>
        @else
          <div class="text-center py-5">
            <i class="icon-base ti tabler-chart-bar text-muted fs-1 mb-3"></i>
            <h5 class="text-muted">No donation history</h5>
            <p class="text-muted">Start making donations to see your impact reports!</p>
            <a href="{{ route('donate-now') }}" class="btn btn-primary">
              <i class="icon-base ti tabler-plus me-1"></i>
              Make Donation
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script>
  // Monthly Donations Chart
  @if($monthly_donations->count() > 0)
  const monthlyData = @json($monthly_donations);
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  const chartData = new Array(12).fill(0);
  
  monthlyData.forEach(item => {
    chartData[item.month - 1] = parseFloat(item.total);
  });

  const options = {
    chart: {
      type: 'area',
      height: 300,
      toolbar: {
        show: false
      }
    },
    series: [{
      name: 'Donations',
      data: chartData
    }],
    xaxis: {
      categories: months
    },
    colors: ['#667eea'],
    fill: {
      type: 'gradient',
      gradient: {
        shadeIntensity: 1,
        opacityFrom: 0.7,
        opacityTo: 0.3,
        stops: [0, 90, 100]
      }
    },
    stroke: {
      curve: 'smooth',
      width: 2
    },
    tooltip: {
      y: {
        formatter: function (val) {
          return "$" + val.toFixed(2);
        }
      }
    }
  };

  const chart = new ApexCharts(document.querySelector("#monthlyDonationsChart"), options);
  chart.render();
  @endif
</script>
@endpush


