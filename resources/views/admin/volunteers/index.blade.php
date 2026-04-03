@extends('layouts.components.admin.main-layout')

@section('content')
<div class="card">
   <div class="card-header d-flex justify-content-between align-items-center">
    <h4>Volunteers</h4>

    <a href="{{ route('admin.volunteers.export') }}" class="btn btn-success">
        <i class="ti tabler-download me-1"></i> Export Excel
    </a>
</div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Availability</th>
                    <th>Skills</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($volunteers as $v)
                    <tr>
                        <td>{{ $v->name }}</td>
                        <td>{{ $v->phone_no }}</td>
                        <td>{{ $v->email }}</td>
                        <td>{{ $v->availability }}</td>

                        <td>
                            {{ implode(', ', $v->preference->skills ?? []) }}
                        </td>

                        <td>
                            <form method="POST" action="{{ route('admin.volunteers.status', $v->id) }}">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="form-select">
                                    <option value="new" {{ $v->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="active" {{ $v->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $v->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </form>
                        </td>

                        <td>
                            <a href="{{ route('admin.volunteers.show', $v->id) }}" class="btn btn-sm btn-primary">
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
        {{ $volunteers->links() }}
    </div>
</div>
@endsection