@extends('layouts.vuexy.contentNavbarLayout')

@section('title', 'Admin Dashboard')
@section('content')
<div class="row g-6">

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Donations</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $totalDonations }}</h4>
            </div>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="ti ti-heart ti-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Donation Amount</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ \App\Helpers\CurrencyHelper::format($totalDonationAmount / 100) }}</h4>
            </div>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="ti ti-currency-ringgit ti-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Donors</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $totalDonors }}</h4>
            </div>
          </div>
          <span class="badge bg-label-info rounded p-2">
            <i class="ti ti-users ti-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Active Campaigns</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $activeCampaigns }}</h4>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="ti ti-target ti-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Recent Donations</h5>
        <a href="{{ route('admin.donations.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Donor</th>
              <th>Campaign</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($recentDonations as $donation)
              <tr>
                <td>{{ $donation->donor->full_name ?? 'N/A' }}</td>
                <td>{{ $donation->campaign->title ?? 'N/A' }}</td>
                <td>{{ \App\Helpers\CurrencyHelper::format(($donation->amount ?? 0) / 100) }}</td>
                <td>
                  <span class="badge bg-{{ $donation->status === 'success' ? 'success' : ($donation->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($donation->status) }}</span>
                </td>
                <td>{{ $donation->created_at->format('d/m/Y H:i') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">No recent donations</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection