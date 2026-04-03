@extends('layouts.components.admin.main-layout')

@section('title', 'Settings')
@section('description', 'Manage global application settings')

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Application Settings</h5>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-outline-warning btn-sm" onclick="resetSettings()">
            <i class="icon-base ti tabler-refresh me-1"></i>
            Reset to Default
          </button>
        </div>
      </div>
      <div class="card-body">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
          @csrf
          @method('PUT')
          
          <div class="row g-4">
            <!-- Currency Settings -->
            <div class="col-12">
              <h6 class="fw-medium mb-3">Currency Settings</h6>
            </div>
            <div class="col-md-6">
              <label for="currency_symbol" class="form-label">Currency Symbol <span class="text-danger">*</span></label>
              <select class="form-select @error('currency_symbol') is-invalid @enderror" 
                      id="currency_symbol" name="currency_symbol" required>
                <option value="">Select Currency</option>
                @foreach(\App\Helpers\CurrencyHelper::getAvailableSymbols() as $symbol => $name)
                  <option value="{{ $symbol }}" {{ old('currency_symbol', $settings['currency_symbol']) == $symbol ? 'selected' : '' }}>
                    {{ $symbol }} - {{ $name }}
                  </option>
                @endforeach
              </select>
              <small class="text-muted">This symbol will be used throughout the application for all monetary values</small>
              @error('currency_symbol')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Site Settings -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Site Settings</h6>
            </div>
            <div class="col-md-6">
              <label for="site_name" class="form-label">Site Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                     id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" 
                     placeholder="Enter site name" required>
              @error('site_name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label for="site_description" class="form-label">Site Description</label>
              <textarea class="form-control @error('site_description') is-invalid @enderror" 
                        id="site_description" name="site_description" rows="3" 
                        placeholder="Brief description of your website">{{ old('site_description', $settings['site_description']) }}</textarea>
              @error('site_description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Contact Settings -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Contact Settings</h6>
            </div>
            <div class="col-md-6">
              <label for="contact_email" class="form-label">Contact Email</label>
              <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                     id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" 
                     placeholder="contact@example.com">
              @error('contact_email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="contact_phone" class="form-label">Contact Phone</label>
              <input type="text" class="form-control @error('contact_phone') is-invalid @enderror" 
                     id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" 
                     placeholder="+1 (555) 123-4567">
              @error('contact_phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
            <!-- Payment Gateway Settings (KiplePay) -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">KiplePay General Settings</h6>
            </div>
            <div class="col-md-6">
              <label for="kiplepay_merchant_id" class="form-label">Merchant ID</label>
              <input type="text" class="form-control" 
                     id="kiplepay_merchant_id" name="kiplepay_merchant_id" value="{{ old('kiplepay_merchant_id', $settings['kiplepay_merchant_id']) }}" 
                     placeholder="e.g. 80016332">
            </div>
            <div class="col-md-6">
              <label for="kiplepay_environment" class="form-label">Environment</label>
              <select class="form-select" id="kiplepay_environment" name="kiplepay_environment">
                <option value="uat" {{ old('kiplepay_environment', $settings['kiplepay_environment']) == 'uat' ? 'selected' : '' }}>UAT (Testing)</option>
                <option value="production" {{ old('kiplepay_environment', $settings['kiplepay_environment']) == 'production' ? 'selected' : '' }}>Production</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="kiplepay_merchant_secret" class="form-label">Merchant Secret Key</label>
              <div class="input-group input-group-merge">
                <input type="password" class="form-control" 
                       id="kiplepay_merchant_secret" name="kiplepay_merchant_secret" value="{{ old('kiplepay_merchant_secret', $settings['kiplepay_merchant_secret']) }}" 
                       placeholder="Enter merchant secret">
                <span class="input-group-text cursor-pointer" id="toggle-secret"><i class="icon-base ti tabler-eye"></i></span>
              </div>
            </div>
            <div class="col-md-6">
              <label for="kiplepay_hash_type" class="form-label">Hash Type</label>
              <select class="form-select" id="kiplepay_hash_type" name="kiplepay_hash_type">
                <option value="1" {{ old('kiplepay_hash_type', $settings['kiplepay_hash_type']) == '1' ? 'selected' : '' }}>SHA1</option>
                <option value="2" {{ old('kiplepay_hash_type', $settings['kiplepay_hash_type']) == '2' ? 'selected' : '' }}>SHA256</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="kiplepay_recurring_api_key" class="form-label">Recurring Payment API Key <span class="text-muted small">(Optional)</span></label>
              <input type="text" class="form-control" 
                     id="kiplepay_recurring_api_key" name="kiplepay_recurring_api_key" value="{{ old('kiplepay_recurring_api_key', $settings['kiplepay_recurring_api_key']) }}" 
                     placeholder="Enter recurring payment API key">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_return_url" class="form-label">Return URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_return_url" name="kiplepay_return_url" value="{{ old('kiplepay_return_url', $settings['kiplepay_return_url']) }}" 
                        placeholder="/payment/return">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_callback_url" class="form-label">Callback URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_callback_url" name="kiplepay_callback_url" value="{{ old('kiplepay_callback_url', $settings['kiplepay_callback_url']) }}" 
                        placeholder="/payment/callback">
            </div>

            <!-- UAT Configuration -->
            <div class="col-12">
                <h6 class="fw-medium mb-3 mt-4">KiplePay UAT (Testing) URLs</h6>
            </div>
            <div class="col-md-6">
                <label for="kiplepay_uat_gateway_url" class="form-label">Gateway URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_uat_gateway_url" name="kiplepay_uat_gateway_url" value="{{ old('kiplepay_uat_gateway_url', $settings['kiplepay_uat_gateway_url']) }}" 
                        placeholder="https://uat.kiplepay.com/wcgatewayinit.php">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_uat_enquiry_url" class="form-label">Enquiry URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_uat_enquiry_url" name="kiplepay_uat_enquiry_url" value="{{ old('kiplepay_uat_enquiry_url', $settings['kiplepay_uat_enquiry_url']) }}" 
                        placeholder="https://uat.kiplepay.com/enquiry.php">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_uat_api_base_url" class="form-label">API Base URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_uat_api_base_url" name="kiplepay_uat_api_base_url" value="{{ old('kiplepay_uat_api_base_url', $settings['kiplepay_uat_api_base_url']) }}" 
                        placeholder="https://uat.kiplepay.com/api/v2.1/thirdparty/">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_uat_recurring_api_url" class="form-label">Recurring API URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_uat_recurring_api_url" name="kiplepay_uat_recurring_api_url" value="{{ old('kiplepay_uat_recurring_api_url', $settings['kiplepay_uat_recurring_api_url']) }}" 
                        placeholder="https://gwsandbox.webcash.com.my/v1/recurring/generate">
            </div>

            <!-- Production Configuration -->
            <div class="col-12">
                <h6 class="fw-medium mb-3 mt-4">KiplePay Production URLs</h6>
            </div>
            <div class="col-md-6">
                <label for="kiplepay_production_gateway_url" class="form-label">Gateway URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_production_gateway_url" name="kiplepay_production_gateway_url" value="{{ old('kiplepay_production_gateway_url', $settings['kiplepay_production_gateway_url']) }}" 
                        placeholder="https://kiplepay.com/wcgatewayinit.php">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_production_enquiry_url" class="form-label">Enquiry URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_production_enquiry_url" name="kiplepay_production_enquiry_url" value="{{ old('kiplepay_production_enquiry_url', $settings['kiplepay_production_enquiry_url']) }}" 
                        placeholder="https://kiplepay.com/enquiry.php">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_production_api_base_url" class="form-label">API Base URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_production_api_base_url" name="kiplepay_production_api_base_url" value="{{ old('kiplepay_production_api_base_url', $settings['kiplepay_production_api_base_url']) }}" 
                        placeholder="https://kiplepay.com/api/v2.1/thirdparty/">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_production_recurring_api_url" class="form-label">Recurring API URL</label>
                <input type="text" class="form-control" 
                        id="kiplepay_production_recurring_api_url" name="kiplepay_production_recurring_api_url" value="{{ old('kiplepay_production_recurring_api_url', $settings['kiplepay_production_recurring_api_url']) }}" 
                        placeholder="https://gw.webcash.com.my/v1/recurring/generate">
            </div>

            <!-- Test Account Configuration -->
            <div class="col-12">
                <h6 class="fw-medium mb-3 mt-4">KiplePay Test Account</h6>
            </div>
            <div class="col-md-6">
                <label for="kiplepay_test_merchant_id" class="form-label">Test Merchant ID</label>
                <input type="text" class="form-control" 
                        id="kiplepay_test_merchant_id" name="kiplepay_test_merchant_id" value="{{ old('kiplepay_test_merchant_id', $settings['kiplepay_test_merchant_id']) }}" 
                        placeholder="80000155">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_test_merchant_secret" class="form-label">Test Merchant Secret</label>
                <input type="text" class="form-control" 
                        id="kiplepay_test_merchant_secret" name="kiplepay_test_merchant_secret" value="{{ old('kiplepay_test_merchant_secret', $settings['kiplepay_test_merchant_secret']) }}" 
                        placeholder="Enter test secret">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_test_member_id" class="form-label">Test Member ID</label>
                <input type="text" class="form-control" 
                        id="kiplepay_test_member_id" name="kiplepay_test_member_id" value="{{ old('kiplepay_test_member_id', $settings['kiplepay_test_member_id']) }}" 
                        placeholder="20000030">
            </div>
            <div class="col-md-6">
                <label for="kiplepay_test_member_password" class="form-label">Test Member Password</label>
                <input type="text" class="form-control" 
                        id="kiplepay_test_member_password" name="kiplepay_test_member_password" value="{{ old('kiplepay_test_member_password', $settings['kiplepay_test_member_password']) }}" 
                        placeholder="tmp1234">
            </div>
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="icon-base ti tabler-check me-1"></i>
              Save Settings
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Settings Preview -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Settings Preview</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label text-muted">Currency Symbol</label>
          <p class="fw-medium" id="currency-preview">{{ $settings['currency_symbol'] }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label text-muted">Sample Amount</label>
          <p class="fw-medium" id="amount-preview">{{ $settings['currency_symbol'] }} 1,250.00</p>
        </div>
        <div class="mb-3">
          <label class="form-label text-muted">Site Name</label>
          <p class="fw-medium" id="site-name-preview">{{ $settings['site_name'] }}</p>
        </div>
        <div class="mb-3">
          <label class="form-label text-muted">Site Description</label>
          <p class="text-muted" id="site-desc-preview">{{ $settings['site_description'] ?: 'No description provided' }}</p>
        </div>
      </div>
    </div>

    <!-- Currency Examples -->
    <div class="card mt-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Common Currency Symbols</h5>
      </div>
      <div class="card-body">
        <div class="row g-2">
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('RM')">RM (Malaysia)</button>
          </div>
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('$')">$ (USD)</button>
          </div>
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('€')">€ (EUR)</button>
          </div>
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('£')">£ (GBP)</button>
          </div>
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('¥')">¥ (JPY)</button>
          </div>
          <div class="col-6">
            <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="setCurrency('₹')">₹ (INR)</button>
          </div>
        </div>
        <div class="mt-2">
          <small class="text-muted">Click any button above to quickly select that currency</small>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reset Confirmation Modal -->
<div class="modal fade" id="resetModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Reset Settings</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to reset all settings to their default values? This action cannot be undone.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form action="{{ route('admin.settings.reset') }}" method="POST" class="d-inline">
          @csrf
          <button type="submit" class="btn btn-warning">Reset Settings</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function setCurrency(symbol) {
  document.getElementById('currency_symbol').value = symbol;
  updatePreview();
}

function updatePreview() {
  const currency = document.getElementById('currency_symbol').value;
  const siteName = document.getElementById('site_name').value;
  const siteDesc = document.getElementById('site_description').value;
  
  document.getElementById('currency-preview').textContent = currency;
  document.getElementById('amount-preview').textContent = currency + ' 1,250.00';
  document.getElementById('site-name-preview').textContent = siteName || 'No name provided';
  document.getElementById('site-desc-preview').textContent = siteDesc || 'No description provided';
}

function resetSettings() {
  const modal = new bootstrap.Modal(document.getElementById('resetModal'));
  modal.show();
}

// Update preview on input change
document.addEventListener('DOMContentLoaded', function() {
  // Handle dropdown change
  document.getElementById('currency_symbol').addEventListener('change', updatePreview);
  
  // Handle text inputs
  const textInputs = ['site_name', 'site_description'];
  textInputs.forEach(id => {
    document.getElementById(id).addEventListener('input', updatePreview);
  });
  
  // Toggle secret visibility
  const toggleSecret = document.getElementById('toggle-secret');
  if (toggleSecret) {
    toggleSecret.addEventListener('click', function() {
      const input = document.getElementById('kiplepay_merchant_secret');
      const icon = this.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('tabler-eye');
        icon.classList.add('tabler-eye-off');
      } else {
        input.type = 'password';
        icon.classList.remove('tabler-eye-off');
        icon.classList.add('tabler-eye');
      }
    });
  }
});
</script>
@endpush
