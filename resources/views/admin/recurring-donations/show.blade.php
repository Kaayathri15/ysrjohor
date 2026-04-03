@extends('layouts.admin')

@section('title', 'Recurring Donation Details')

@section('content')
<div class="row">
    <!-- Recurring Donation Info -->
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <div class="card mb-4">
            <div class="card-body">
                <div class="user-avatar-section">
                    <div class="d-flex align-items-center flex-column">
                        <div class="user-info text-center">
                            @if($donation->donor)
                                <h4 class="mb-2">{{ $donation->donor->name ?? $donation->donor->full_name }}</h4>
                                <span class="badge bg-label-secondary mt-1">{{ $donation->donor->email }}</span>
                            @else
                                <h4 class="mb-2 text-danger">Unknown Donor</h4>
                                <span class="badge bg-label-secondary mt-1">ID: {{ $donation->donor_id }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center flex-wrap my-4 py-2 border-top border-bottom">
                    <div class="d-flex align-items-center py-2 gap-3">
                        <div class="avatar avatar-sm">
                            <div class="avatar-initial bg-label-primary rounded">
                                <i class="icon-base ti tabler-wallet"></i>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-0">{{ \App\Helpers\CurrencyHelper::format($totalCollected) }}</h5>
                            <small class="text-muted d-block mb-1">Total Collected</small>
                            @if($donation->fee_recovery)
                                <span class="badge bg-label-info">Fee Recovery: Enabled</span>
                            @else
                                <span class="badge bg-label-secondary">Fee Recovery: Disabled</span>
                            @endif
                        </div>
                    </div>
                </div>

                <h5 class="pb-2 border-bottom mb-4">Details</h5>
                <div class="info-container">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <span class="fw-bold me-2">Frequency:</span>
                            <span class="text-capitalize">{{ $donation->recurring_frequency }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Start Date:</span>
                            <span>{{ $donation->recurring_start_date ? $donation->recurring_start_date->format('d M Y') : $donation->created_at->format('d M Y') }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Amount Per Cycle:</span>
                            <span>{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Cycles:</span>
                            <span>{{ $successfulCycles }} of {{ $donation->recurring_installments ? $donation->recurring_installments : '∞' }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Next Charge Date:</span>
                            <span>{{ $donation->next_recurring_date ? $donation->next_recurring_date->format('d M Y') : 'N/A' }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Status:</span>
                            @if($donation->recurring_status == 'active')
                                <span class="badge bg-label-success">Active</span>
                            @elseif($donation->recurring_status == 'cancelled')
                                <span class="badge bg-label-danger">Cancelled</span>
                            @else
                                <span class="badge bg-label-warning">{{ ucfirst($donation->recurring_status) }}</span>
                            @endif
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold me-2">Reference:</span>
                            <span>{{ $donation->payment_reference }}</span>
                        </li>
                    </ul>

                    @if($donation->recurring_status == 'active')
                        <div class="d-flex justify-content-center pt-3">
                            <form action="{{ route('admin.recurring-donations.stop', $donation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to stop this recurring subscription?');">
                                @csrf
                                <button type="submit" class="btn btn-label-danger suspend-user">Stop Subscription</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /Recurring Donation Info -->

    <!-- Billing History -->
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
        <div class="card mb-4">
            <h5 class="card-header">Billing History</h5>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donation->children()->latest()->get() as $child)
                            <tr>
                                <td>#{{ $child->id }}</td>
                                <td>{{ $child->created_at->format('d M Y H:i') }}</td>
                                <td>{{ \App\Helpers\CurrencyHelper::format($child->amount) }}</td>
                                <td>
                                    @if($child->status == 'completed')
                                        <span class="badge bg-label-success">Paid</span>
                                    @elseif($child->status == 'failed')
                                        <span class="badge bg-label-danger">Failed</span>
                                    @else
                                        <span class="badge bg-label-warning">{{ ucfirst($child->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.donations.show', $child->id) }}" class="btn btn-icon btn-text-secondary rounded-pill" title="View Donation Details">
                                        <i class="icon-base ti tabler-eye fs-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- /Billing History -->
</div>
@endsection
