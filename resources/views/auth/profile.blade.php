@extends('layouts.vuexy.contentNavbarLayout')

@section('title', 'Profile')

@section('content')
  <div class="row">
    <div class="col-12 col-lg-8">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <div>
            <h5 class="card-title mb-0">Profile Details</h5>
            <small class="text-muted">Update your personal information</small>
          </div>
          <div class="d-flex align-items-center">
            <span class="badge bg-label-primary d-inline-flex align-items-center">
              <i class="ti ti-shield me-1"></i>{{ ucfirst($user->role->name ?? 'No Role') }}
            </span>
          </div>
        </div>
        <div class="card-body">
          @if (session('success'))
            <div class="alert alert-success" role="alert">
              <i class="ti ti-checks me-2"></i>{{ session('success') }}
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger" role="alert">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="row g-4">
              <div class="col-md-6">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6">
                <label class="form-label">Last Login</label>
                <input type="text" class="form-control" value="{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Never' }}" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Member Since</label>
                <input type="text" class="form-control" value="{{ $user->created_at->format('d/m/Y') }}" readonly>
              </div>
              <div class="col-md-6">
                <label class="form-label">Account Status</label>
                <input type="text" class="form-control" value="{{ $user->is_active ? 'Active' : 'Inactive' }}" readonly>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
              <a href="{{ route('change-password') }}" class="btn btn-outline-primary">
                <i class="ti ti-key me-1"></i> Change Password
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy me-1"></i> Update Profile
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-xl mb-3">
            <span class="avatar-initial rounded-circle bg-label-primary"><i class="ti ti-user"></i></span>
          </div>
          <h6 class="mb-1">{{ $user->name }}</h6>
          <small class="text-muted">{{ $user->email }}</small>
          <hr class="my-3">
          <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100">
            <i class="ti ti-arrow-left me-1"></i> Back to Dashboard
          </a>
        </div>
      </div>
    </div>
  </div>
@endsection
