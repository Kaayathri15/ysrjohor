<form action="{{ $route }}" method="POST">
  @csrf
  @if($method !== 'POST')
    @method($method)
  @endif

  <div class="card mb-4">
    <div class="card-body">
      <div class="row g-4">
        <div class="col-md-6">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required />
          @error('title')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Slug</label>
          <input type="text" name="slug" class="form-control" value="{{ old('slug', $page->slug) }}" required />
          @error('slug')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
          <label class="form-label">Content</label>
          <textarea name="content" class="form-control" rows="10">{{ old('content', $page->content) }}</textarea>
          @error('content')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select name="status" class="form-select" required>
            <option value="draft" {{ old('status', $page->status) === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status', $page->status) === 'published' ? 'selected' : '' }}>Published</option>
          </select>
          @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
          <label class="form-label">Type</label>
          <input type="text" name="type" class="form-control" value="{{ old('type', $page->type) }}" placeholder="e.g. legal, info" />
          @error('type')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
          <label class="form-label">Sort Order</label>
          <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $page->sort_order) }}" min="0" />
          @error('sort_order')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 form-check mt-4 pt-2">
          <input type="checkbox" name="show_in_menu" id="show_in_menu" class="form-check-input" value="1" {{ old('show_in_menu', $page->show_in_menu) ? 'checked' : '' }} />
          <label for="show_in_menu" class="form-check-label">Show in Menu</label>
          @error('show_in_menu')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4 form-check mt-4 pt-2">
          <input type="checkbox" name="is_homepage" id="is_homepage" class="form-check-input" value="1" {{ old('is_homepage', $page->is_homepage) ? 'checked' : '' }} />
          <label for="is_homepage" class="form-check-label">Set as Homepage</label>
          @error('is_homepage')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-primary" type="submit">Save</button>
    <a class="btn btn-secondary" href="{{ route('admin.pages.index') }}">Cancel</a>
  </div>
</form>


