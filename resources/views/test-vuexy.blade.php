@extends('layouts.admin')

@section('title', 'Vuexy Integration Test')
@section('description', 'Testing Vuexy template integration')

@section('content')
<div class="row g-6">
  <!-- Test Card -->
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Vuexy Integration Test</h5>
      </div>
      <div class="card-body">
        <div class="alert alert-success" role="alert">
          <h4 class="alert-heading">Success!</h4>
          <p>The Vuexy template has been successfully integrated into your Laravel application.</p>
          <hr>
          <p class="mb-0">You can now use the Vuexy design system for your admin dashboard.</p>
        </div>
        
        <div class="row">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Features Available</h5>
                <ul class="list-unstyled">
                  <li><i class="icon-base ti tabler-check text-success me-2"></i>Vuexy Layout System</li>
                  <li><i class="icon-base ti tabler-check text-success me-2"></i>Bootstrap 5 Components</li>
                  <li><i class="icon-base ti tabler-check text-success me-2"></i>Iconify Icons</li>
                  <li><i class="icon-base ti tabler-check text-success me-2"></i>Responsive Design</li>
                  <li><i class="icon-base ti tabler-check text-success me-2"></i>Modern UI Components</li>
                </ul>
              </div>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title">Next Steps</h5>
                <ul class="list-unstyled">
                  <li><i class="icon-base ti tabler-arrow-right text-primary me-2"></i>Customize the admin dashboard</li>
                  <li><i class="icon-base ti tabler-arrow-right text-primary me-2"></i>Add your own components</li>
                  <li><i class="icon-base ti tabler-arrow-right text-primary me-2"></i>Configure the menu system</li>
                  <li><i class="icon-base ti tabler-arrow-right text-primary me-2"></i>Set up user management</li>
                  <li><i class="icon-base ti tabler-arrow-right text-primary me-2"></i>Deploy your application</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        
        <div class="mt-4">
          <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
            <i class="icon-base ti tabler-dashboard me-2"></i>
            Go to Admin Dashboard
          </a>
          <a href="{{ route('home') }}" class="btn btn-outline-secondary ms-2">
            <i class="icon-base ti tabler-home me-2"></i>
            Back to Home
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
