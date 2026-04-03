@extends('layouts.vuexy.contentNavbarLayout')

@section('title', 'Settings')

@section('content')
  <div class="row">
    <div class="col-12 col-lg-8">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title mb-0">Site Settings</h5>
          <small class="text-muted">Configure basic site preferences</small>
        </div>
        <div class="card-body">
          @if (session('success'))
            <div class="alert alert-success" role="alert">
              <i class="ti ti-checks me-2"></i>{{ session('success') }}
            </div>
          @endif

          <form method="POST" action="{{ route('admin.settings.save') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
              <div class="col-md-6">
                <label for="site_name" class="form-label">Site Name</label>
                <input type="text" id="site_name" name="site_name" class="form-control" value="{{ config('app.name', 'Foundation') }}">
              </div>
              <div class="col-md-6">
                <label for="contact_email" class="form-label">Contact Email</label>
                <input type="email" id="contact_email" name="contact_email" class="form-control" value="{{ config('mail.from.address') }}">
              </div>
              <div class="col-md-6">
                <label for="logo" class="form-label">Logo</label>
                <input type="file" id="logo" name="logo" class="form-control" accept=".png,.jpg,.jpeg,.svg">
                @if (!empty($settings['logo_path']))
                  <div class="mt-2">
                    <img src="/{{ $settings['logo_path'] }}" alt="Logo" class="img-fluid" style="max-height: 60px;">
                  </div>
                @endif
              </div>
              <div class="col-md-6">
                <label for="site_icon" class="form-label">Site Icon</label>
                <input type="file" id="site_icon" name="site_icon" class="form-control" accept=".png,.ico">
                @if (!empty($settings['icon_path']))
                  <div class="mt-2">
                    <img src="/{{ $settings['icon_path'] }}" alt="Site Icon" class="img-fluid" style="max-height: 60px;">
                  </div>
                @endif
              </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-4">
              <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="card h-100">
        <div class="card-header">
          <h6 class="mb-0">Quick Actions</h6>
        </div>
        <div class="card-body">
          <a href="{{ route('profile') }}" class="btn btn-outline-primary w-100 mb-2"><i class="ti ti-user me-1"></i> Profile</a>
          <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100"><i class="ti ti-dashboard me-1"></i> Dashboard</a>
        </div>
      </div>
    </div>
  </div>
@endsection


