@extends('layouts.components.admin.main-layout')

@section('title', 'Payment Methods Management')
@section('description', 'Manage payment methods and their availability')

@section('content')
<div class="row g-4 mb-4">
  <!-- Statistics Cards -->
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Methods</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['total_methods'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-credit-card text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Enabled</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['enabled_methods'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-circle-check text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Disabled</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ $stats['disabled_methods'] }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-circle-x text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6 col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <div class="card-info">
            <p class="card-text">Total Volume</p>
            <div class="d-flex align-items-end mb-2">
              <h4 class="card-title mb-0 me-2">{{ \App\Helpers\CurrencyHelper::format($stats['total_volume']) }}</h4>
            </div>
          </div>
          <div class="card-icon">
            <i class="icon-base ti tabler-currency-ringgit text-info"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Payment Methods Management -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <div>
      <h5 class="card-title mb-0">Payment Methods Management</h5>
      <small class="text-muted">All payment methods from KiplePay API v6.24 documentation</small>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-primary btn-sm" onclick="syncPaymentMethods()">
        <i class="icon-base ti tabler-refresh me-1"></i>
        Sync from Config
      </button>
      <button class="btn btn-primary btn-sm" onclick="bulkAction('enable')">
        <i class="icon-base ti tabler-check me-1"></i>
        Enable Selected
      </button>
      <button class="btn btn-warning btn-sm" onclick="bulkAction('disable')">
        <i class="icon-base ti tabler-x me-1"></i>
        Disable Selected
      </button>
    </div>
  </div>
  
  <!-- Filters -->
  <div class="card-body">
    <form method="GET" class="row g-3 mb-4">
      <div class="col-md-4">
        <label for="search" class="form-label">Search</label>
        <input type="text" class="form-control" id="search" name="search" 
               value="{{ request('search') }}" placeholder="Search by name, code, or description">
      </div>
      <div class="col-md-3">
        <label for="category" class="form-label">Category</label>
        <select class="form-select" id="category" name="category">
          <option value="">All Categories</option>
          @foreach($categories as $key => $label)
            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="">All Status</option>
          <option value="enabled" {{ request('status') == 'enabled' ? 'selected' : '' }}>Enabled</option>
          <option value="disabled" {{ request('status') == 'disabled' ? 'selected' : '' }}>Disabled</option>
        </select>
      </div>
      <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2">
          <i class="icon-base ti tabler-search me-1"></i>
          Filter
        </button>
        <a href="{{ route('admin.payment-methods.index') }}" class="btn btn-outline-secondary">
          <i class="icon-base ti tabler-x me-1"></i>
          Clear
        </a>
      </div>
    </form>

    <!-- Payment Methods by Category - Organized by Type -->
    @php
      $categoryIcons = [
        'cards' => 'tabler-credit-card',
        'banking' => 'tabler-building-bank',
        'e_wallets' => 'tabler-device-mobile',
        'other_methods' => 'tabler-qrcode'
      ];
      
      $categoryNames = [
        'cards' => 'Credit/Debit Cards',
        'banking' => 'Online Banking',
        'e_wallets' => 'E-Wallets',
        'other_methods' => 'Other'
      ];
    @endphp
    
    @foreach($groupedMethods as $category => $methods)
      <div class="payment-method-category mb-4" data-category="{{ $category }}">
        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-md flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-{{ $category === 'cards' ? 'primary' : ($category === 'e_wallets' ? 'info' : ($category === 'banking' ? 'warning' : 'secondary')) }}">
                <i class="icon-base ti {{ $categoryIcons[$category] ?? 'tabler-wallet' }}"></i>
              </span>
            </div>
            <div>
              <h5 class="mb-0">{{ $categoryNames[$category] ?? config("payment_methods.categories.{$category}", ucfirst(str_replace('_', ' ', $category))) }}</h5>
              <small class="text-muted">
                {{ $methods->where('is_enabled', true)->count() }} of {{ $methods->count() }} enabled
              </small>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="badge bg-label-secondary">{{ $methods->count() }} methods</span>
            <div class="form-check form-switch">
              <input class="form-check-input category-toggle" type="checkbox" 
                     data-category="{{ $category }}" 
                     id="category-{{ $category }}"
                     data-combined="{{ $category === 'banking' ? 'online_banking,fpx_banks' : ($category === 'other_methods' ? 'qr,other' : $category) }}"
                     {{ $methods->every(fn($m) => $m->is_enabled) ? 'checked' : '' }}>
              <label class="form-check-label" for="category-{{ $category }}">
                Enable All
              </label>
            </div>
          </div>
        </div>
        
        <div class="row g-3">
          @foreach($methods as $method)
            <div class="col-md-6 col-lg-4 col-xl-3">
              <div class="card payment-method-card {{ !$method->is_enabled ? 'disabled' : '' }}">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="d-flex align-items-center">
                      <div class="avatar flex-shrink-0 me-2">
                        <span class="avatar-initial rounded bg-label-primary">
                          @if($method->icon)
                            <i class="fa fa-{{ $method->icon }}"></i>
                          @else
                            <i class="fa fa-wallet"></i>
                          @endif
                        </span>
                      </div>
                      <div>
                        <h6 class="mb-0">{{ $method->name }}</h6>
                        <small class="text-muted">{{ $method->code }}</small>
                      </div>
                    </div>
                    <div class="form-check form-switch">
                      <input class="form-check-input method-toggle" type="checkbox" 
                             data-method-id="{{ $method->id }}"
                             id="method-{{ $method->id }}"
                             {{ $method->is_enabled ? 'checked' : '' }}>
                    </div>
                  </div>
                  
                  @if($method->description)
                    <p class="text-muted small mb-2">{{ $method->description }}</p>
                  @endif
                  
                  <div class="d-flex gap-2 mt-2">
                    @if($method->is_popular)
                      <span class="badge bg-label-info">
                        <i class="icon-base ti tabler-star me-1"></i>
                        Popular
                      </span>
                    @endif
                    @if($method->is_enabled)
                      <span class="badge bg-success">Enabled</span>
                    @else
                      <span class="badge bg-warning">Disabled</span>
                    @endif
                  </div>
                  
                  <div class="mt-3 pt-2 border-top">
                    <div class="form-check form-check-inline">
                      <input class="form-check-input method-checkbox" type="checkbox" 
                             value="{{ $method->id }}" 
                             id="select-{{ $method->id }}">
                      <label class="form-check-label small" for="select-{{ $method->id }}">
                        Select
                      </label>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary float-end" 
                            onclick="editMethod({{ $method->id }})">
                      <i class="icon-base ti tabler-edit me-1"></i>
                      Edit
                    </button>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @endforeach

    @if($paymentMethods->isEmpty())
      <div class="text-center py-5">
        <i class="icon-base ti tabler-credit-card-off text-muted mb-3" style="font-size: 3rem;"></i>
        <p class="text-muted mb-0">No payment methods found</p>
      </div>
    @endif
  </div>
</div>

<!-- Edit Method Modal -->
<div class="modal fade" id="editMethodModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Payment Method</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editMethodForm" onsubmit="event.preventDefault(); saveMethod();">
          <input type="hidden" id="edit_method_id" name="id">
          
          <div class="mb-3">
            <label class="form-label">Payment Method</label>
            <input type="text" class="form-control" id="edit_method_name" readonly disabled style="background-color: #f5f5f5;">
            <small class="text-muted">Code: <span id="edit_method_code"></span></small>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Description <span class="text-muted">(Optional)</span></label>
            <textarea class="form-control" id="edit_description" name="description" rows="3" placeholder="Optional description for this payment method"></textarea>
            <small class="text-muted">Leave empty if no description is needed</small>
          </div>
          
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Display Order</label>
              <input type="number" class="form-control" id="edit_display_order" name="display_order" min="0" value="0">
              <small class="text-muted">Lower numbers appear first</small>
            </div>
            <div class="col-md-6 mb-3">
              <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" id="edit_is_popular" name="is_popular">
                <label class="form-check-label" for="edit_is_popular">
                  Mark as Popular
                </label>
                <small class="d-block text-muted mt-1">Show in popular section</small>
              </div>
            </div>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Processing Fee <span class="text-muted">(Optional)</span></label>
            <div class="row">
              <div class="col-md-4 mb-2">
                <select class="form-select" id="edit_fee_type" name="fee_type" onchange="updateFeeAmountFieldState()">
                  <option value="">No Fee</option>
                  <option value="percentage">Percentage (%)</option>
                  <option value="fixed">Fixed Amount</option>
                </select>
              </div>
              <div class="col-md-8 mb-2">
                <input type="number" class="form-control" id="edit_fee_amount" name="fee_amount" 
                       step="0.0001" min="0" placeholder="0.00" disabled>
                <small class="text-muted">For percentage: e.g., 2.9 for 2.9% | For fixed: e.g., 0.30</small>
              </div>
            </div>
            <small class="text-muted">Leave empty if no processing fee applies to this payment method</small>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="saveMethod()" id="saveMethodBtn">
          <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true" id="saveMethodSpinner"></span>
          <span id="saveMethodText">Save Changes</span>
        </button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
let currentEditMethod = null;

// Update fee amount field state based on fee type selection
function updateFeeAmountFieldState() {
  const editFeeType = document.getElementById('edit_fee_type');
  const editFeeAmount = document.getElementById('edit_fee_amount');
  
  if (editFeeType && editFeeAmount) {
    const feeType = editFeeType.value;
    
    if (feeType === '' || feeType === null) {
      // No Fee selected - disable the field and clear its value
      editFeeAmount.disabled = true;
      editFeeAmount.value = '';
      editFeeAmount.placeholder = 'Select fee type first';
    } else {
      // Percentage or Fixed selected - enable the field
      editFeeAmount.disabled = false;
      if (feeType === 'percentage') {
        editFeeAmount.placeholder = '0.00';
      } else if (feeType === 'fixed') {
        editFeeAmount.placeholder = '0.00';
      }
    }
  }
}

// Toggle individual method status
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.method-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
      const methodId = this.dataset.methodId;
      toggleMethodStatus(methodId, this.checked);
    });
  });

  // Category toggle
  document.querySelectorAll('.category-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
      const displayCategory = this.dataset.category;
      const combinedCategories = this.dataset.combined ? this.dataset.combined.split(',') : [displayCategory];
      const enable = this.checked;
      
      // Get all payment method cards in this category section
      const categorySection = this.closest('.payment-method-category');
      const methodIds = Array.from(categorySection.querySelectorAll('.payment-method-card'))
        .map(card => {
          const checkbox = card.querySelector('.method-toggle');
          return checkbox ? checkbox.dataset.methodId : null;
        })
        .filter(id => id !== null);

      bulkToggleMethods(methodIds, enable);
    });
  });
});

function toggleMethodStatus(methodId, enable) {
  fetch(`{{ url('admin/payment-methods') }}/${methodId}/toggle`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      enable: enable
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showNotification('success', data.message);
      const card = document.querySelector(`[data-method-id="${methodId}"]`)?.closest('.payment-method-card');
      if (card) {
        if (data.is_enabled) {
          card.classList.remove('disabled');
        } else {
          card.classList.add('disabled');
        }
      }
    } else {
      showNotification('error', data.message || 'Failed to update payment method');
      // Revert toggle
      const toggle = document.querySelector(`[data-method-id="${methodId}"]`);
      if (toggle) toggle.checked = !enable;
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showNotification('error', 'An error occurred while updating payment method');
    // Revert toggle
    const toggle = document.querySelector(`[data-method-id="${methodId}"]`);
    if (toggle) toggle.checked = !enable;
  });
}

function bulkToggleMethods(methodIds, enable) {
  if (methodIds.length === 0) return;
  
  fetch('{{ route("admin.payment-methods.bulk-update") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      action: enable ? 'enable' : 'disable',
      method_ids: methodIds
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showNotification('success', data.message);
      location.reload();
    } else {
      showNotification('error', data.message || 'Failed to update payment methods');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showNotification('error', 'An error occurred while updating payment methods');
  });
}

function bulkAction(action) {
  const selectedIds = Array.from(document.querySelectorAll('.method-checkbox:checked'))
    .map(checkbox => parseInt(checkbox.value));

  if (selectedIds.length === 0) {
    showNotification('warning', 'Please select at least one payment method');
    return;
  }

  if (!confirm(`Are you sure you want to ${action} ${selectedIds.length} payment method(s)?`)) {
    return;
  }

  fetch('{{ route("admin.payment-methods.bulk-update") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    },
    body: JSON.stringify({
      action: action,
      method_ids: selectedIds
    })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      showNotification('success', data.message);
      setTimeout(() => location.reload(), 1000);
    } else {
      showNotification('error', data.message || 'Failed to update payment methods');
    }
  })
  .catch(error => {
    console.error('Error:', error);
    showNotification('error', 'An error occurred while updating payment methods');
  });
}

function editMethod(methodId) {
  if (!methodId) {
    showNotification('error', 'Invalid payment method ID');
    return;
  }
  
  console.log('Loading payment method:', methodId);
  
  fetch(`{{ url('admin/payment-methods') }}/${methodId}`, {
    method: 'GET',
    headers: {
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
  })
  .then(response => {
    console.log('Response status:', response.status);
    if (!response.ok) {
      return response.text().then(text => {
        console.error('Error response:', text);
        try {
          const errorData = JSON.parse(text);
          throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
        } catch (e) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
      });
    }
    return response.json();
  })
  .then(data => {
    console.log('Received data:', data);
    
    // Check if response has error format
    if (data.success === false) {
      throw new Error(data.message || 'Failed to load payment method');
    }
    
    // Ensure we have the required data
    if (!data.id) {
      throw new Error('Invalid payment method data received');
    }
    
    // Check if all required elements exist
    const editMethodId = document.getElementById('edit_method_id');
    const editMethodName = document.getElementById('edit_method_name');
    const editMethodCode = document.getElementById('edit_method_code');
    const editDescription = document.getElementById('edit_description');
    const editDisplayOrder = document.getElementById('edit_display_order');
    const editIsPopular = document.getElementById('edit_is_popular');
    const modalElement = document.getElementById('editMethodModal');
    
    if (!editMethodId || !editMethodName || !editMethodCode || !editDescription || !editDisplayOrder || !editIsPopular || !modalElement) {
      console.error('Missing form elements:', {
        editMethodId: !!editMethodId,
        editMethodName: !!editMethodName,
        editMethodCode: !!editMethodCode,
        editDescription: !!editDescription,
        editDisplayOrder: !!editDisplayOrder,
        editIsPopular: !!editIsPopular,
        modalElement: !!modalElement
      });
      throw new Error('Form elements not found. Please refresh the page.');
    }
    
    currentEditMethod = methodId;
    editMethodId.value = data.id;
    editMethodName.value = data.name || '';
    editMethodCode.textContent = data.code || '';
    editDescription.value = data.description || '';
    editDisplayOrder.value = data.display_order || 0;
    editIsPopular.checked = data.is_popular || false;
    
    // Set fee fields
    const editFeeType = document.getElementById('edit_fee_type');
    const editFeeAmount = document.getElementById('edit_fee_amount');
    if (editFeeType) {
      editFeeType.value = data.fee_type || '';
      // Update fee amount field state based on fee type (enables/disables field)
      updateFeeAmountFieldState();
      // Now set the value after field state is updated
      if (editFeeAmount) {
        editFeeAmount.value = data.fee_amount || '';
      }
    }
    
    // Initialize and show modal
    const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    modal.show();
  })
  .catch(error => {
    console.error('Error loading payment method:', error);
    showNotification('error', error.message || 'Failed to load payment method details');
  });
}

function saveMethod() {
  const methodId = currentEditMethod;
  
  if (!methodId) {
    showNotification('error', 'No payment method selected');
    return;
  }
  
  // Get form elements
  const editDescription = document.getElementById('edit_description');
  const editDisplayOrder = document.getElementById('edit_display_order');
  const editIsPopular = document.getElementById('edit_is_popular');
  
  if (!editDescription || !editDisplayOrder || !editIsPopular) {
    showNotification('error', 'Form elements not found. Please refresh the page.');
    return;
  }
  
  const editFeeType = document.getElementById('edit_fee_type');
  const editFeeAmount = document.getElementById('edit_fee_amount');
  
  const data = {
    description: editDescription.value || '',
    display_order: parseInt(editDisplayOrder.value) || 0,
    is_popular: editIsPopular.checked || false,
    fee_type: editFeeType ? editFeeType.value || null : null,
    fee_amount: editFeeType && editFeeType.value && editFeeAmount ? parseFloat(editFeeAmount.value) || null : null
  };

  console.log('Saving payment method:', methodId, data);
  
  // Show loading state
  const saveBtn = document.getElementById('saveMethodBtn');
  const saveSpinner = document.getElementById('saveMethodSpinner');
  const saveText = document.getElementById('saveMethodText');
  if (saveBtn) saveBtn.disabled = true;
  if (saveSpinner) saveSpinner.classList.remove('d-none');
  if (saveText) saveText.textContent = 'Saving...';

  fetch(`{{ url('admin/payment-methods') }}/${methodId}`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    },
    body: JSON.stringify(data)
  })
  .then(response => {
    console.log('Save response status:', response.status);
    if (!response.ok) {
      return response.text().then(text => {
        console.error('Error response:', text);
        try {
          const errorData = JSON.parse(text);
          throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
        } catch (e) {
          if (text.includes('CSRF')) {
            throw new Error('Session expired. Please refresh the page and try again.');
          }
          throw new Error(`HTTP error! status: ${response.status}`);
        }
      });
    }
    return response.json();
  })
  .then(data => {
    console.log('Save response data:', data);
    // Reset loading state
    if (saveBtn) saveBtn.disabled = false;
    if (saveSpinner) saveSpinner.classList.add('d-none');
    if (saveText) saveText.textContent = 'Save Changes';
    
    if (data.success) {
      showNotification('success', data.message);
      const modalElement = document.getElementById('editMethodModal');
      if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
          modal.hide();
        }
      }
      setTimeout(() => location.reload(), 1000);
    } else {
      showNotification('error', data.message || 'Failed to update payment method');
    }
  })
  .catch(error => {
    console.error('Error saving payment method:', error);
    // Reset loading state
    if (saveBtn) saveBtn.disabled = false;
    if (saveSpinner) saveSpinner.classList.add('d-none');
    if (saveText) saveText.textContent = 'Save Changes';
    
    showNotification('error', error.message || 'An error occurred while updating payment method');
  });
}

function syncPaymentMethods() {
  if (!confirm('This will sync payment methods from configuration. Continue?')) {
    return;
  }

  fetch('{{ route("admin.payment-methods.sync") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    }
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      location.reload();
    } else {
      console.error(data.message || 'Failed to sync payment methods');
    }
  })
  .catch(error => {
    console.error('Error:', error);
  });
}

function showNotification(type, message) {
  // Use your notification system or simple alert
  const alertClass = type === 'success' ? 'alert-success' : 
                    type === 'error' ? 'alert-danger' : 'alert-warning';
  const alertHtml = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>`;
  
  // Add to page or use toast notification
  const container = document.querySelector('.card-body') || document.body;
  const alertDiv = document.createElement('div');
  alertDiv.innerHTML = alertHtml;
  container.insertBefore(alertDiv.firstElementChild, container.firstChild);
  
  setTimeout(() => {
    const alerts = container.querySelectorAll('.alert');
    if (alerts.length > 0) {
      alerts[0].remove();
    }
  }, 5000);
}
</script>

<style>
.payment-method-card.disabled {
  opacity: 0.6;
  background-color: #f5f5f5;
}

.payment-method-card {
  transition: all 0.3s ease;
}

.payment-method-card:hover {
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.payment-method-category {
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 1.5rem;
}

.payment-method-category:last-child {
  border-bottom: none;
}
</style>
@endpush

