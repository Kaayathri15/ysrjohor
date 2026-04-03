@extends('layouts.components.donor.main-layout')

@section('title', 'Donor Dashboard')
@section('description', 'Foundation Digital Platform - Donor Dashboard')

@section('content')
<div class="row g-6">


  <div class="col-12">
    <div class="card donor-portal-header">
      <div class="card-body text-center py-5">
        <h2 class="text-white mb-3">Welcome back, {{ $donor->first_name }}!</h2>
        <p class="text-white-50 mb-4">Thank you for making a difference in our community</p>
          <a href="{{ route('donate-now') }}" class="btn btn-light btn-lg">
            <i class="icon-base ti tabler-plus me-2"></i>
            Make New Donation
          </a>
      </div>
    </div>
  </div>


  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card donor-stats-card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Donated</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">${{ number_format($stats['total_donations'], 2) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-currency-dollar text-white fs-1"></i>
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
            <p class="card-text">Donations Made</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['donation_count'] }}</h4>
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
            <p class="card-text">Pending Donations</p>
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
            <p class="card-text">Campaigns Supported</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['favorite_campaigns'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-target text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between">
        <div class="card-title mb-0">
          <h5 class="mb-1">Recent Donations</h5>
          <p class="card-subtitle">Your latest contributions</p>
        </div>
        <a href="{{ route('donor.donations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body">
        @if($recent_donations->count() > 0)
          <div class="table-responsive">
            <table class="table table-borderless">
              <thead>
                <tr>
                  <th>Campaign</th>
                  <th>Amount</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recent_donations as $donation)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-3">
                        <span class="avatar-initial rounded bg-label-primary">
                          {{ strtoupper(substr(strip_tags($donation->campaign->title), 0, 2)) }}
                        </span>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ strip_tags($donation->campaign->title) }}</h6>
                        <small class="text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($donation->campaign->description), 50) }}</small>
                      </div>
                    </div>
                  </td>
                  <td><span class="fw-semibold">${{ number_format($donation->amount, 2) }}</span></td>
                  <td>{{ $donation->created_at->format('d/m/Y') }}</td>
                  <td>
                    @if($donation->status === 'completed')
                      <span class="badge bg-success">Completed</span>
                    @elseif($donation->status === 'pending')
                      <span class="badge bg-warning">Pending</span>
                    @else
                      <span class="badge bg-danger">Failed</span>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <div class="text-center py-4">
            <i class="icon-base ti tabler-heart text-muted fs-1 mb-3"></i>
            <h5 class="text-muted">No donations yet</h5>
            <p class="text-muted">Start making a difference by making your first donation!</p>
            <a href="{{ route('donate-now') }}" class="btn btn-primary">Make Donation</a>
          </div>
        @endif
      </div>
    </div>
  </div>




  @if($monthly_donations->count() > 0)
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
  @endif


  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Quick Actions</h5>
        <p class="card-subtitle">Common tasks and shortcuts</p>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-lg-3 col-md-6">
            <a href="{{ route('donate-now') }}" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
              <i class="icon-base ti tabler-plus fs-1 mb-2"></i>
              <span class="fw-semibold">Make Donation</span>
              <small class="text-muted">Support a cause</small>
            </a>
          </div>

          <div class="col-lg-3 col-md-6">
            <a href="{{ route('donor.reports.index') }}" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
              <i class="icon-base ti tabler-chart-bar fs-1 mb-2"></i>
              <span class="fw-semibold">View Reports</span>
              <small class="text-muted">Track your impact</small>
            </a>
          </div>
          <div class="col-lg-3 col-md-6">
            <a href="{{ route('donor.profile.show') }}" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center py-4">
              <i class="icon-base ti tabler-user fs-1 mb-2"></i>
              <span class="fw-semibold">My Profile</span>
              <small class="text-muted">Manage account</small>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Recent Activity</h5>
        <p class="card-subtitle">Your latest actions and updates</p>
      </div>
      <div class="card-body">
        <div class="timeline">
          @php
            $activities = collect();
            
            // Add recent donations
            foreach($recent_donations as $donation) {
              $activities->push([
                'type' => 'donation',
                'title' => 'Donated $' . number_format($donation->amount, 2) . ' to ' . strip_tags($donation->campaign->title),
                'date' => $donation->created_at,
                'icon' => 'tabler-heart',
                'color' => 'success'
              ]);
            }
            
            // Add profile updates (if any)
            if($donor->updated_at > $donor->created_at) {
              $activities->push([
                'type' => 'profile',
                'title' => 'Updated profile information',
                'date' => $donor->updated_at,
                'icon' => 'tabler-user',
                'color' => 'info'
              ]);
            }
            
            // Sort by date and limit to 10
            $activities = $activities->sortByDesc('date')->take(10);
          @endphp

          @if($activities->count() > 0)
            @foreach($activities as $activity)
            <div class="timeline-item">
              <div class="timeline-marker">
                <i class="icon-base ti {{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
              </div>
              <div class="timeline-content">
                <h6 class="mb-1">{{ $activity['title'] }}</h6>
                <small class="text-muted">{{ $activity['date']->diffForHumans() }}</small>
              </div>
            </div>
            @endforeach
          @else
            <div class="text-center py-4">
              <i class="icon-base ti tabler-activity text-muted fs-1 mb-3"></i>
              <h6 class="text-muted">No recent activity</h6>
              <p class="text-muted small">Your activity will appear here</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>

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
@endsection

