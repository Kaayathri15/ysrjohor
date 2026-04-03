@php
use Illuminate\Support\Facades\Route;
use App\Helpers\Helpers;
$configData = Helpers::appClasses();
@endphp


<aside id="layout-menu" class="layout-menu menu-vertical menu" @foreach ($configData['menuAttributes'] as $attribute=>
  $value)
  {{ $attribute }}="{{ $value }}" @endforeach>


  @if (!isset($navbarFull))
  <div class="app-brand demo">
    <a href="{{ route('donor.dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo">@include('_partials.macros')</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
      <i class="icon-base ti tabler-x d-block d-xl-none"></i>
    </a>
  </div>
  @endif

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">

    <li class="menu-item {{ Route::currentRouteName() === 'donor.dashboard' ? 'active' : '' }}">
      <a href="{{ route('donor.dashboard') }}" class="menu-link">
        <i class="icon-base ti tabler-dashboard me-2"></i>
        <div>Dashboard</div>
      </a>
    </li>


    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'donor.profile') ? 'active' : '' }}">
      <a href="{{ route('donor.profile.show') }}" class="menu-link">
        <i class="icon-base ti tabler-user me-2"></i>
        <div>My Profile</div>
      </a>
    </li>


    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'donor.donations') ? 'active' : '' }}">
      <a href="{{ route('donor.donations.index') }}" class="menu-link">
        <i class="icon-base ti tabler-credit-card me-2"></i>
        <div>My Donations</div>
      </a>
    </li>


    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'donor.recurring-donations') ? 'active' : '' }}">
      <a href="{{ route('donor.recurring-donations.index') }}" class="menu-link">
        <i class="icon-base ti tabler-repeat me-2"></i>
        <div>My Subscriptions</div>
      </a>
    </li>




    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'donor.reports') ? 'active' : '' }}">
      <a href="{{ route('donor.reports.index') }}" class="menu-link">
        <i class="icon-base ti tabler-chart-bar me-2"></i>
        <div>Reports</div>
      </a>
    </li>



    <li class="menu-header small">
      <span class="menu-header-text">Quick Actions</span>
    </li>


    <li class="menu-item">
      <a href="{{ route('donate-now') }}" class="menu-link" target="_blank">
        <i class="icon-base ti tabler-plus me-2"></i>
        <div>Make Donation</div>
      </a>
    </li>




    <li class="menu-item">
      <a href="{{ route('contact') }}" class="menu-link" target="_blank">
        <i class="icon-base ti tabler-help me-2"></i>
        <div>Help & Support</div>
      </a>
    </li>
  </ul>


  <form method="POST" id="logout-form" action="{{ route('logout') }}" style="display: none;">
    @csrf
  </form>

</aside>


