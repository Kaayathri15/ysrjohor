@extends('layouts.components.donor.main-layout')

@section('title', 'Subscription Details')

@section('content')
<div class="row">
    <!-- Recurring Donation Info -->
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Plan Details</h5>
                    @if($donation->recurring_status == 'active')
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">{{ ucfirst($donation->recurring_status) }}</span>
                    @endif
                </div>

                <div class="info-container">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Campaign:</span>
                            <span class="fs-5">{{ $donation->campaign->title ?? 'General Fund' }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Amount per Cycle:</span>
                            <span class="fs-4 text-primary fw-bold">{{ \App\Helpers\CurrencyHelper::format($donation->amount) }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Cycles Completed:</span>
                            <span>{{ $successfulCycles }} of {{ $donation->recurring_installments ? $donation->recurring_installments : 'Unlimited' }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Next Charge Date:</span>
                            <span>{{ $donation->next_recurring_date ? $donation->next_recurring_date->format('d M Y') : 'N/A' }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Frequency:</span>
                            <span class="text-capitalize">{{ $donation->recurring_frequency }}</span>
                        </li>
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Start Date:</span>
                            <span>{{ $donation->created_at->format('d M Y') }}</span>
                        </li>
                        @if($donation->recurring_end_date)
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">End Date:</span>
                            <span>{{ $donation->recurring_end_date->format('d M Y') }}</span>
                        </li>
                        @endif
                        <li class="mb-3">
                            <span class="fw-bold d-block text-muted mb-1">Total Contributions:</span>
                            <span>{{ \App\Helpers\CurrencyHelper::format($totalCollected) }} ({{ $successfulCycles }} Cycles)</span>
                            <div class="mt-1">
                                @if($donation->fee_recovery)
                                    <div class="badge bg-info">Fee Recovery Enabled</div>
                                @else
                                    <div class="badge bg-secondary">Fee Recovery Disabled</div>
                                @endif
                            </div>
                        </li>
                    </ul>

                    @if($donation->recurring_status == 'active')
                        <div class="d-grid mt-4">
                            <form action="{{ route('donor.recurring-donations.stop', $donation->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this subscription? future scheduled payments will be stopped.');">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    Cancel Subscription
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Billing History -->
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
        <div class="card mb-4">
            <h5 class="card-header border-bottom">Billing History</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donation->children()->latest()->get() as $child)
                            <tr>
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
                                    <a href="{{ route('donor.donations.show', $child->id) }}" class="btn btn-icon btn-text-secondary rounded-pill" title="View Donation Details">
                                        <i class="icon-base ti tabler-eye fs-4"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-4">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
