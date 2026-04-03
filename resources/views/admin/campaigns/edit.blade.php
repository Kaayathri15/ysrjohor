@extends('layouts.components.admin.main-layout')

@section('title', 'Edit Campaign')
@section('description', 'Edit campaign information')

@section('page-style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css">
<style>
#description-editor .ql-editor { min-height: 180px; font-size: inherit; }
#description-editor .ql-container { font-family: inherit; }
/* Contain Quill styling and avoid affecting adjacent sections */
#description-editor { display: block; margin-bottom: 1rem; overflow: hidden; position: relative; z-index: 0; }
#description-editor .ql-toolbar, #description-editor .ql-container { margin: 0 !important; }
#description-editor .ql-toolbar.ql-snow { 
  border: 1px solid var(--bs-border-color) !important; 
  border-bottom: 0 !important; 
  border-radius: .375rem .375rem 0 0; 
}
#description-editor .ql-container.ql-snow { 
  border: 1px solid var(--bs-border-color) !important; 
  border-radius: 0 0 .375rem .375rem; 
}
#description-editor .ql-editor img { max-width: 100%; height: auto; }
#description-editor .ql-editor p { margin-bottom: .5rem; }
#description-editor .ql-container { background-color: #fff; }
.quill-field { background-color: #fff; padding: .25rem; border-radius: .375rem; }
.quill-field + .row, .quill-field + * { margin-top: .5rem; }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Edit Campaign Information</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.campaigns.show', $campaign) }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to Details
          </a>
        </div>
      </div>
      <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          
          <div class="row g-3">
            <!-- Basic Information -->
            <div class="col-12">
              <h6 class="fw-medium mb-3">Basic Information</h6>
            </div>
            <div class="col-md-6">
              <label for="name" class="form-label">Campaign Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" 
                     id="name" name="name" value="{{ old('name', $campaign->name) }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="campaign_type" class="form-label">Campaign Type <span class="text-danger">*</span></label>
              <select class="form-select @error('campaign_type') is-invalid @enderror" id="campaign_type" name="campaign_type" required>
                <option value="">Select Type</option>
                <option value="education" {{ old('campaign_type', $campaign->campaign_type) == 'education' ? 'selected' : '' }}>Education</option>
                <option value="healthcare" {{ old('campaign_type', $campaign->campaign_type) == 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                <option value="emergency" {{ old('campaign_type', $campaign->campaign_type) == 'emergency' ? 'selected' : '' }}>Emergency Relief</option>
                <option value="environment" {{ old('campaign_type', $campaign->campaign_type) == 'environment' ? 'selected' : '' }}>Environment</option>
                <option value="community" {{ old('campaign_type', $campaign->campaign_type) == 'community' ? 'selected' : '' }}>Community Development</option>
                <option value="other" {{ old('campaign_type', $campaign->campaign_type) == 'other' ? 'selected' : '' }}>Other</option>
              </select>
              @error('campaign_type')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label for="short_description" class="form-label">Short Description <span class="text-danger">*</span></label>
              <textarea class="form-control @error('short_description') is-invalid @enderror" 
                        id="short_description" name="short_description" rows="2" required 
                        placeholder="Brief description for campaign cards (max 500 characters)">{{ old('short_description', $campaign->short_description) }}</textarea>
              @error('short_description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <div class="quill-field">
                <label for="description" class="form-label">About This Campaign (Full Description) <span class="text-danger">*</span></label>
                <div id="description-editor" style="min-height: 220px;"></div>
                <input type="hidden" id="description" name="description" value="{{ old('description', $campaign->description) }}" />
                @error('description')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <!-- Campaign Settings -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Campaign Settings</h6>
            </div>
            <div class="col-md-6">
              <label for="goal_amount" class="form-label">Goal Amount {{ \App\Helpers\CurrencyHelper::symbolForLabel() }} <span class="text-danger">*</span></label>
              <input type="number" class="form-control @error('goal_amount') is-invalid @enderror" 
                     id="goal_amount" name="goal_amount" value="{{ old('goal_amount', $campaign->goal_amount) }}" 
                     min="1" step="0.01" required>
              @error('goal_amount')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                     id="start_date" name="start_date" value="{{ old('start_date', $campaign->start_date?->format('Y-m-d')) }}" required>
              @error('start_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
              <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                     id="end_date" name="end_date" value="{{ old('end_date', $campaign->end_date?->format('Y-m-d')) }}" required>
              @error('end_date')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Campaign Features -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Campaign Features</h6>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1" 
                       {{ old('is_featured', $campaign->is_featured) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_featured">Featured Campaign</label>
              </div>
              <small class="text-muted">Display this campaign prominently on the homepage</small>
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input" id="is_urgent" name="is_urgent" value="1" 
                       {{ old('is_urgent', $campaign->is_urgent) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_urgent">Urgent Campaign</label>
              </div>
              <small class="text-muted">Mark as urgent to attract immediate attention</small>
            </div>

            <!-- Images -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Campaign Images</h6>
            </div>
            <div class="col-md-6">
              <label for="featured_image" class="form-label">Featured Image</label>
              @if($campaign->featured_image)
                <div class="mb-2" id="featured_image_current">
                  <img src="{{ asset('storage/' . $campaign->featured_image) }}" 
                       alt="Featured image" 
                       class="img-thumbnail d-block"
                       style="max-width: 200px;">
                  <button type="button" class="btn btn-sm btn-outline-danger mt-1" id="remove_featured_image_existing">
                    <i class="icon-base ti tabler-x me-1"></i>Remove Image
                  </button>
                  <small class="text-muted d-block mt-1">Current featured image</small>
                  <input type="hidden" name="remove_featured_image" id="remove_featured_image_flag" value="0">
                </div>
              @endif
              <div id="featured_image_preview" class="mb-2" style="display: none;">
                <img id="featured_image_preview_img" src="" alt="Preview" class="img-thumbnail d-block" style="max-width: 200px;">
                <button type="button" class="btn btn-sm btn-outline-danger mt-1" id="remove_featured_image_new">
                  <i class="icon-base ti tabler-x me-1"></i>Remove
                </button>
              </div>
              <input type="file" class="form-control @error('featured_image') is-invalid @enderror" 
                     id="featured_image" name="featured_image" accept="image/*">
              <small class="text-muted">JPEG, PNG, JPG, GIF - Max: 2MB</small>
              @error('featured_image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Summary Section -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Summary Section</h6>
            </div>
            <div class="col-12">
              <label for="summary" class="form-label">Summary</label>
              <textarea class="form-control @error('summary') is-invalid @enderror" 
                        id="summary" name="summary" rows="3" 
                        placeholder="Short campaign summary section">{{ old('summary', $campaign->summary) }}</textarea>
              @error('summary')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <!-- Challenge Section -->
            <div class="col-12">
              <h6 class="fw-medium mb-3 mt-4">Challenge Section</h6>
            </div>
            <div class="col-12">
              <label for="challenge" class="form-label">Challenge</label>
              <textarea class="form-control @error('challenge') is-invalid @enderror" 
                        id="challenge" name="challenge" rows="3" 
                        placeholder="Describe the key challenge addressed">{{ old('challenge', $campaign->challenge) }}</textarea>
              @error('challenge')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-6">
              <label for="challenge_image" class="form-label">Challenge Image</label>
              @if($campaign->challenge_image)
                <div class="mb-2" id="challenge_image_current">
                  <img src="{{ asset('storage/' . $campaign->challenge_image) }}" 
                       alt="Challenge image" 
                       class="img-thumbnail d-block"
                       style="max-width: 200px;">
                  <button type="button" class="btn btn-sm btn-outline-danger mt-1" id="remove_challenge_image_existing">
                    <i class="icon-base ti tabler-x me-1"></i>Remove Image
                  </button>
                  <small class="text-muted d-block mt-1">Current challenge image</small>
                  <input type="hidden" name="remove_challenge_image" id="remove_challenge_image_flag" value="0">
                </div>
              @endif
              <div id="challenge_image_preview" class="mb-2" style="display: none;">
                <img id="challenge_image_preview_img" src="" alt="Preview" class="img-thumbnail d-block" style="max-width: 200px;">
                <button type="button" class="btn btn-sm btn-outline-danger mt-1" id="remove_challenge_image_new">
                  <i class="icon-base ti tabler-x me-1"></i>Remove
                </button>
              </div>
              <input type="file" class="form-control @error('challenge_image') is-invalid @enderror" 
                     id="challenge_image" name="challenge_image" accept="image/*">
              <small class="text-muted">Shown beside challenge bullets</small>
              @error('challenge_image')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <label class="form-label">Challenge Bullets</label>
              <div id="challenge-bullets-container">
                @if($campaign->challenge_bullets && count($campaign->challenge_bullets) > 0)
                  @foreach($campaign->challenge_bullets as $index => $bullet)
                    <div class="challenge-bullet-item mb-2">
                      <div class="input-group">
                        <input type="text" name="challenge_bullets[]" class="form-control" 
                               value="{{ $bullet }}" placeholder="Bullet point">
                        <button type="button" class="btn btn-outline-danger remove-challenge-bullet" 
                                {{ count($campaign->challenge_bullets) <= 1 ? 'style=display:none' : '' }}>
                          <i class="icon-base ti tabler-x"></i>
                        </button>
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="challenge-bullet-item mb-2">
                    <div class="input-group">
                      <input type="text" name="challenge_bullets[]" class="form-control" placeholder="Bullet point">
                      <button type="button" class="btn btn-outline-danger remove-challenge-bullet" style="display: none;">
                        <i class="icon-base ti tabler-x"></i>
                      </button>
                    </div>
                  </div>
                @endif
              </div>
              <button type="button" id="add-challenge-bullet" class="btn btn-outline-primary btn-sm mt-1">
                <i class="icon-base ti tabler-plus me-1"></i>Add Bullet
              </button>
            </div>
            <div class="col-12">
              <label for="challenge_extra_text" class="form-label">Challenge Extra Text</label>
              <textarea class="form-control @error('challenge_extra_text') is-invalid @enderror" 
                        id="challenge_extra_text" name="challenge_extra_text" rows="3" 
                        placeholder="Text below the bullets">{{ old('challenge_extra_text', $campaign->challenge_extra_text) }}</textarea>
              @error('challenge_extra_text')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.campaigns.show', $campaign) }}" class="btn btn-outline-secondary">
              Cancel
            </a>
            <button type="submit" name="status" value="draft" class="btn btn-outline-primary">
              <i class="icon-base ti tabler-edit me-1"></i>
              Save as Draft
            </button>
            <button type="submit" name="status" value="active" class="btn btn-primary">
              <i class="icon-base ti tabler-check me-1"></i>
              Update Campaign
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Campaign Preview -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Campaign Preview</h5>
      </div>
      <div class="card-body">
        <div class="text-center text-muted">
          <i class="icon-base ti tabler-eye" style="font-size: 2rem;"></i>
          <p class="mt-2">Campaign preview will appear here after creation</p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Quill editor
    const quill = new Quill('#description-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                ['link', 'image'],
                ['clean']
            ]
        }
    });

    // Update hidden input when content changes
    quill.on('text-change', function() {
        document.getElementById('description').value = quill.root.innerHTML;
    });

    // Set initial content if editing
    const initialContent = document.getElementById('description').value;
    if (initialContent) {
        quill.root.innerHTML = initialContent;
    }

    // Challenge bullets functionality
    let bulletCount = document.querySelectorAll('.challenge-bullet-item').length;

    document.getElementById('add-challenge-bullet').addEventListener('click', function() {
        const container = document.getElementById('challenge-bullets-container');
        const newBullet = document.createElement('div');
        newBullet.className = 'challenge-bullet-item mb-2';
        newBullet.innerHTML = `
            <div class="input-group">
                <input type="text" name="challenge_bullets[]" class="form-control" placeholder="Bullet point">
                <button type="button" class="btn btn-outline-danger remove-challenge-bullet">
                    <i class="icon-base ti tabler-x"></i>
                </button>
            </div>
        `;
        container.appendChild(newBullet);
        bulletCount++;

        // Show remove buttons if more than one bullet
        if (bulletCount > 1) {
            document.querySelectorAll('.remove-challenge-bullet').forEach(btn => {
                btn.style.display = 'block';
            });
        }
    });

    // Remove bullet functionality
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-challenge-bullet')) {
            e.target.closest('.challenge-bullet-item').remove();
            bulletCount--;

            // Hide remove buttons if only one bullet left
            if (bulletCount <= 1) {
                document.querySelectorAll('.remove-challenge-bullet').forEach(btn => {
                    btn.style.display = 'none';
                });
            }
        }
    });

    // Featured image handling
    const featuredImageInput = document.getElementById('featured_image');
    const featuredImagePreview = document.getElementById('featured_image_preview');
    const featuredImagePreviewImg = document.getElementById('featured_image_preview_img');
    const removeFeaturedImageNewBtn = document.getElementById('remove_featured_image_new');
    const removeFeaturedImageExistingBtn = document.getElementById('remove_featured_image_existing');
    const removeFeaturedImageFlag = document.getElementById('remove_featured_image_flag');
    const featuredImageCurrent = document.getElementById('featured_image_current');

    if (featuredImageInput) {
        // Handle new file selection
        featuredImageInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    featuredImagePreviewImg.src = e.target.result;
                    featuredImagePreview.style.display = 'block';
                    // Clear removal flag when new file is selected
                    if (removeFeaturedImageFlag) {
                        removeFeaturedImageFlag.value = '0';
                    }
                    // Hide existing image preview since new one will replace it
                    if (featuredImageCurrent) {
                        featuredImageCurrent.style.display = 'none';
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Remove new selected image
        if (removeFeaturedImageNewBtn) {
            removeFeaturedImageNewBtn.addEventListener('click', function() {
                featuredImageInput.value = '';
                featuredImagePreview.style.display = 'none';
                featuredImagePreviewImg.src = '';
            });
        }

        // Remove existing image
        if (removeFeaturedImageExistingBtn) {
            removeFeaturedImageExistingBtn.addEventListener('click', function() {
                if (removeFeaturedImageFlag) {
                    removeFeaturedImageFlag.value = '1';
                }
                if (featuredImageCurrent) {
                    featuredImageCurrent.style.display = 'none';
                }
                // Clear file input if it has a value
                if (featuredImageInput.value) {
                    featuredImageInput.value = '';
                }
                if (featuredImagePreview) {
                    featuredImagePreview.style.display = 'none';
                }
            });
        }
    }

    // Challenge image handling
    const challengeImageInput = document.getElementById('challenge_image');
    const challengeImagePreview = document.getElementById('challenge_image_preview');
    const challengeImagePreviewImg = document.getElementById('challenge_image_preview_img');
    const removeChallengeImageNewBtn = document.getElementById('remove_challenge_image_new');
    const removeChallengeImageExistingBtn = document.getElementById('remove_challenge_image_existing');
    const removeChallengeImageFlag = document.getElementById('remove_challenge_image_flag');
    const challengeImageCurrent = document.getElementById('challenge_image_current');

    if (challengeImageInput) {
        // Handle new file selection
        challengeImageInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    challengeImagePreviewImg.src = e.target.result;
                    challengeImagePreview.style.display = 'block';
                    // Clear removal flag when new file is selected
                    if (removeChallengeImageFlag) {
                        removeChallengeImageFlag.value = '0';
                    }
                    // Hide existing image preview since new one will replace it
                    if (challengeImageCurrent) {
                        challengeImageCurrent.style.display = 'none';
                    }
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        // Remove new selected image
        if (removeChallengeImageNewBtn) {
            removeChallengeImageNewBtn.addEventListener('click', function() {
                challengeImageInput.value = '';
                challengeImagePreview.style.display = 'none';
                challengeImagePreviewImg.src = '';
            });
        }

        // Remove existing image
        if (removeChallengeImageExistingBtn) {
            removeChallengeImageExistingBtn.addEventListener('click', function() {
                if (removeChallengeImageFlag) {
                    removeChallengeImageFlag.value = '1';
                }
                if (challengeImageCurrent) {
                    challengeImageCurrent.style.display = 'none';
                }
                // Clear file input if it has a value
                if (challengeImageInput.value) {
                    challengeImageInput.value = '';
                }
                if (challengeImagePreview) {
                    challengeImagePreview.style.display = 'none';
                }
            });
        }
    }
});
</script>
@endpush