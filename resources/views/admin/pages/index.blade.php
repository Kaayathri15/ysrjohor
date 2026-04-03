@extends('layouts.components.admin.main-layout')

@section('title', 'Static Pages')
@section('description', 'Manage static website pages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h4 class="mb-0">Static Pages</h4>
  <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">Create Page</a>
  </div>

  @if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>Title</th>
            <th>Slug</th>
            <th>Status</th>
            <th>Type</th>
            <th>Show in Menu</th>
            <th>Sort</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pages as $page)
          <tr>
            <td>{{ $page->title }}</td>
            <td><code>{{ $page->slug }}</code></td>
            <td><span class="badge bg-label-{{ $page->status === 'published' ? 'success' : 'secondary' }}">{{ ucfirst($page->status) }}</span></td>
            <td>{{ $page->type ?: '-' }}</td>
            <td>{{ $page->show_in_menu ? 'Yes' : 'No' }}</td>
            <td>{{ $page->sort_order ?? '-' }}</td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.pages.edit', $page) }}">Edit</a>
              <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this page?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">No pages found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $pages->links() }}</div>
  </div>
@endsection


