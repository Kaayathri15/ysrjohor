@php
$containerFooter =
isset($configData['contentLayout']) && $configData['contentLayout'] === 'compact'
? 'container-xxl'
: 'container-fluid';
@endphp

<!-- Donor Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="{{ $containerFooter }}">
        <div class="footer-container d-flex align-items-center justify-content-between py-4">
            <div class="text-body">
                Foundation Digital Platform - Donor Portal
            </div>
            <div class="d-flex align-items-center">
                <span class="text-muted me-3">Welcome, {{ auth()->user()->donor->first_name ?? 'Donor' }}</span>
                <a href="{{ route('donor.dashboard') }}" class="btn btn-sm btn-outline-primary">
                    <i class="icon-base ti tabler-dashboard me-1"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>
</footer>
<!-- / Donor Footer -->

