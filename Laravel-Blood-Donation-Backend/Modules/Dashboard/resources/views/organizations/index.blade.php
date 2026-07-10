@extends('dashboard::components.layouts.dashboard')

@section('title', 'All Organizations')

@section('content')
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-left">
            <h2>All Organizations</h2>
            <p>Manage your organizations</p>
        </div>
        <a href="{{ route('organizations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>Add New Organization
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Organizations Table -->
    <div class="content-card">
        <div class="content-card-header">
            <h4><i class="bi bi-building"></i>Organizations</h4>
            <span class="badge bg-primary">{{ $organizations->total() }} Total</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Zila</th>
                        <th>Upazila</th>
                        <th>Users</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($organizations as $index => $organization)
                    <tr>
                        <td><span class="badge bg-light text-dark">{{ $organizations->firstItem() + $index }}</span></td>
                        <td>
                            @if($organization->img)
                                <img src="{{ asset('storage/' . $organization->img) }}" alt="{{ $organization->name }}"
                                    style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px; border-radius: 8px;">
                                    <i class="bi bi-building text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $organization->name }}</div>
                            @if($organization->details)
                                <small class="text-muted">{{ Str::limit($organization->details, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $organization->zila->name ?? 'N/A' }}</td>
                        <td>{{ $organization->upazila->name ?? 'N/A' }}</td>
                        <td><span class="badge bg-success">{{ $organization->users->count() }}</span></td>
                        <td>
                            <a href="{{ route('organizations.edit', $organization) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('organizations.destroy', $organization) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this organization?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No organizations found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($organizations->hasPages())
        <div class="p-3">
            {{ $organizations->links() }}
        </div>
        @endif
    </div>
@endsection
