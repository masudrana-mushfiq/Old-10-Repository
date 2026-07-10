@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Donars</h1>
        <a href="{{ route('donar.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Donar
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Blood Group</th>
                            <th>Zila</th>
                            <th>Upazila</th>
                            <th>Available</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(($donars ?? []) as $donar)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $donar->name }}</td>
                                <td>{{ $donar->phone_number }}</td>
                                <td>{{ $donar->donar?->blood_group ?? '-' }}</td>
                                <td>{{ $donar->zila->name ?? '-' }}</td>
                                <td>{{ $donar->upazila->name ?? '-' }}</td>
                                <td>
                                   @if(($donar->donar->available ?? false))
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('donar.show', $donar->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('donar.edit', $donar->id) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('donar.destroy', $donar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this donar?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">No donars found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
