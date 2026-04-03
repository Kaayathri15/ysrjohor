@extends('layouts.admin')

@section('title', 'Recurring Donations')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom">
                <h4 class="card-title">Recurring Donations</h4>
            </div>
            
            <div class="card-datatable table-responsive pt-0">
                <table class="datatables-recurring table">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Donor</th>
                            <th>Campaign</th>
                            <th>Amount (Cycle)</th>
                            <th>Frequency</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                            <tr>
                                <td>#{{ $donation->id }}</td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center user-name">
                                        <div class="d-flex flex-column">
                                            @if($donation->donor)
                                                <a href="{{ route('admin.donors.show', $donation->donor->id) }}" class="text-body text-truncate">
                                                    <span class="fw-semibold">{{ $donation->donor->name ?? $donation->donor->full_name }}</span>
                                                </a>
                                                <small class="text-muted">{{ $donation->donor->email }}</small>
                                            @else
                                                <span class="text-danger fw-semibold">Unknown Donor</span>
                                                <small class="text-muted">ID: {{ $donation->donor_id }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $donation->campaign->title ?? 'General Fund' }}</td>
                                <td>{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</td>
                                <td>
                                    <span class="text-capitalize">{{ $donation->recurring_frequency }}</span>
                                </td>
                                <td>
                                    @if($donation->recurring_status == 'active')
                                        <span class="badge bg-label-success">Active</span>
                                    @elseif($donation->recurring_status == 'cancelled')
                                        <span class="badge bg-label-danger">Cancelled</span>
                                    @elseif($donation->recurring_status == 'completed')
                                        <span class="badge bg-label-secondary">Completed</span>
                                    @else
                                        <span class="badge bg-label-warning">{{ ucfirst($donation->recurring_status ?? 'Pending') }}</span>
                                    @endif
                                </td>
                                <td>{{ $donation->recurring_start_date ? $donation->recurring_start_date->format('d M Y') : $donation->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" 
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                          Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                          <li>
                                            <a class="dropdown-item" href="{{ route('admin.recurring-donations.show', $donation->id) }}">
                                              <i class="icon-base ti tabler-eye me-2"></i>
                                              View Details
                                            </a>
                                          </li>
                                          @if($donation->recurring_status == 'active')
                                            <li>
                                                <form action="{{ route('admin.recurring-donations.stop', $donation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to stop this recurring donation?');">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="icon-base ti tabler-ban me-2"></i>
                                                        Stop Recurring
                                                    </button>
                                                </form>
                                            </li>
                                          @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No recurring donations found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $donations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
