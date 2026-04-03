@extends('layouts.admin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4>Partners</h4>

    <a href="{{ route('admin.partners.export') }}" class="btn btn-success">
        <i class="ti tabler-download me-1"></i> Export Excel
    </a>
</div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Agency</th>
                    <th>Contact Person</th>
                    <th>Phone</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($partners as $p)
                    <tr>
                        <td>{{ $p->agency_name }}</td>
                        <td>{{ $p->contact_person }}</td>
                        <td>{{ $p->contact_phone }}</td>
                        <td>{{ $p->organization_type }}</td>

                        <td>{{ $p->profile->partnership_category ?? '-' }}</td>

                        <td>
                            <form method="POST" action="{{ route('admin.partners.status', $p->id) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="form-select">
                                    <option value="new" {{ $p->documents->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="active" {{ $p->documents->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $p->documents->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            <a href="{{ route('admin.partners.show', $p->id) }}" class="btn btn-sm btn-primary">
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">
        {{ $partners->links() }}
    </div>
</div>
@endsection