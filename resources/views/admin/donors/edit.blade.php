@extends('layouts.components.admin.main-layout')

@section('title', 'Edit Donor')
@section('description', 'Edit donor information')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Edit Donor Information</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.donors.show', $donor) }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to Details
          </a>
        </div>
      </div>
      <div class="card-body">
        <form action="{{ route('admin.donors.update', $donor) }}" method="POST">
          @csrf
          @method('PUT')
          
          <div class="row g-3">
            <!-- Personal Information -->
            <div class="col-12">
              <h6 class="fw-medium mb-3">Personal Information</h6>
            </div>
            <div class="col-md-6">
              <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                     id="first_name" name="first_name" value="{{ old('first_name', $donor->first_name) }}" required>
              @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                     id="last_name" name="last_name" value="{{ old('last_name', $donor->last_name) }}" required>
              @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" 
                     id="email" name="email" value="{{ old('email', $donor->email) }}" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone</label>
              <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                     id="phone" name="phone" value="{{ old('phone', $donor->phone) }}">
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Address Information -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Address Information</h6>
            </div>
            <div class="col-12">
              <label for="address" class="form-label">Address</label>
              <textarea class="form-control @error('address') is-invalid @enderror" 
                        id="address" name="address" rows="2">{{ old('address', $donor->address) }}</textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4">
              <label for="city" class="form-label">City</label>
              <input type="text" class="form-control @error('city') is-invalid @enderror" 
                     id="city" name="city" value="{{ old('city', $donor->city) }}">
              @error('city')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4">
              <label for="state" class="form-label">State</label>
              <input type="text" class="form-control @error('state') is-invalid @enderror" 
                     id="state" name="state" value="{{ old('state', $donor->state) }}">
              @error('state')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4">
              <label for="postal_code" class="form-label">Postal Code</label>
              <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                     id="postal_code" name="postal_code" value="{{ old('postal_code', $donor->postal_code) }}">
              @error('postal_code')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="country" class="form-label">Country</label>
              <input type="text" class="form-control @error('country') is-invalid @enderror" 
                     id="country" name="country" value="{{ old('country', $donor->country) }}">
              @error('country')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Account Security -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Account Security</h6>
            </div>
            <div class="col-md-6">
              <label for="password" class="form-label">New Password</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" 
                     id="password" name="password" autocomplete="new-password">
              <div class="form-text">Leave blank to keep current password.</div>
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="password_confirmation" class="form-label">Confirm Password</label>
              <input type="password" class="form-control" 
                     id="password_confirmation" name="password_confirmation" autocomplete="new-password">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="force_password_change" name="force_password_change" value="1" {{ old('force_password_change', $donor->user->needs_password_change ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="force_password_change">
                        Force password change on next login
                    </label>
                </div>
            </div>

            <!-- Status and Notes -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Status & Notes</h6>
            </div>
            <div class="col-md-6">
              <label for="is_active" class="form-label">Status</label>
              <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                <option value="1" {{ old('is_active', $donor->is_active) ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !old('is_active', $donor->is_active) ? 'selected' : '' }}>Inactive</option>
              </select>
              @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label for="notes" class="form-label">Notes</label>
              <textarea class="form-control @error('notes') is-invalid @enderror" 
                        id="notes" name="notes" rows="3" 
                        placeholder="Add any notes about this donor...">{{ old('notes', $donor->notes) }}</textarea>
              @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.donors.show', $donor) }}" class="btn btn-outline-secondary">
              Cancel
            </a>
            <button type="submit" class="btn btn-primary">
              <i class="icon-base ti tabler-check me-1"></i>
              Update Donor
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
