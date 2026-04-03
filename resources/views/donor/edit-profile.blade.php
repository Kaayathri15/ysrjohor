@extends('layouts.components.donor.main-layout')

@section('title', 'Edit Profile')
@section('description', 'Update your donor profile information')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Edit Profile</h5>
        <p class="card-subtitle">Update your donor profile information</p>
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success">
            <i class="icon-base ti tabler-check me-1"></i>
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div class="alert alert-danger">
            <i class="icon-base ti tabler-alert-circle me-1"></i>
            {{ session('error') }}
          </div>
        @endif

        <form action="{{ route('donor.profile.update', $donor) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <!-- Personal Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Personal Information</h6>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                       id="first_name" name="first_name" value="{{ old('first_name', $donor->first_name) }}" required>
                @error('first_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                       id="last_name" name="last_name" value="{{ old('last_name', $donor->last_name) }}" required>
                @error('last_name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email', $donor->email) }}" required>
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                       id="phone" name="phone" value="{{ old('phone', $donor->phone) }}">
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Address Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Address Information</h6>
            </div>
            <div class="col-12">
              <div class="mb-3">
                <label for="address" class="form-label">Street Address</label>
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" name="address" rows="2">{{ old('address', $donor->address) }}</textarea>
                @error('address')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control @error('city') is-invalid @enderror" 
                       id="city" name="city" value="{{ old('city', $donor->city) }}">
                @error('city')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="state" class="form-label">State/Province</label>
                <input type="text" class="form-control @error('state') is-invalid @enderror" 
                       id="state" name="state" value="{{ old('state', $donor->state) }}">
                @error('state')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-4">
              <div class="mb-3">
                <label for="postal_code" class="form-label">Postal Code</label>
                <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                       id="postal_code" name="postal_code" value="{{ old('postal_code', $donor->postal_code) }}">
                @error('postal_code')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-12">
              <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input type="text" class="form-control @error('country') is-invalid @enderror" 
                       id="country" name="country" value="{{ old('country', $donor->country) }}">
                @error('country')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Additional Information -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Additional Information</h6>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                       id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $donor->date_of_birth) }}">
                @error('date_of_birth')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                  <option value="">Select Gender</option>
                  <option value="male" {{ old('gender', $donor->gender) === 'male' ? 'selected' : '' }}>Male</option>
                  <option value="female" {{ old('gender', $donor->gender) === 'female' ? 'selected' : '' }}>Female</option>
                  <option value="other" {{ old('gender', $donor->gender) === 'other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('gender')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="occupation" class="form-label">Occupation</label>
                <input type="text" class="form-control @error('occupation') is-invalid @enderror" 
                       id="occupation" name="occupation" value="{{ old('occupation', $donor->occupation) }}">
                @error('occupation')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="company" class="form-label">Company</label>
                <input type="text" class="form-control @error('company') is-invalid @enderror" 
                       id="company" name="company" value="{{ old('company', $donor->company) }}">
                @error('company')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-12">
              <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea class="form-control @error('notes') is-invalid @enderror" 
                          id="notes" name="notes" rows="3">{{ old('notes', $donor->notes) }}</textarea>
                @error('notes')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Profile Photo -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Profile Photo</h6>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="profile_photo" class="form-label">Upload Photo</label>
                <input type="file" class="form-control @error('profile_photo') is-invalid @enderror"
                       id="profile_photo" name="profile_photo" accept="image/*">
                @error('profile_photo')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Max file size: 2MB. Supported formats: JPEG, PNG, JPG, GIF</small>
              </div>
            </div>
            <div class="col-md-6">
              @if($donor->profile_photo)
                <div class="mb-3">
                  <label class="form-label">Current Photo</label>
                  <div>
                    <img src="{{ asset('storage/' . $donor->profile_photo) }}" 
                         alt="Profile Photo" 
                         class="img-thumbnail" 
                         style="width: 100px; height: 100px; object-fit: cover;">
                  </div>
                </div>
              @endif
            </div>
          </div>

          <!-- Change Password -->
          <div class="row mb-4">
            <div class="col-12">
              <h6 class="mb-3">Change Password</h6>
              <div class="alert alert-info">
                <i class="icon-base ti tabler-info-circle me-2"></i>
                Leave password fields empty if you don't want to change your password.
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                       id="current_password" name="current_password">
                @error('current_password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                       id="new_password" name="new_password">
                @error('new_password')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                       id="new_password_confirmation" name="new_password_confirmation">
                @error('new_password_confirmation')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="d-flex justify-content-end gap-3">
            <a href="{{ route('donor.profile.show', $donor) }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
              <i class="icon-base ti tabler-check me-1"></i>
              Update Profile
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection