@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Donor Requests</h1>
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
                            <th>Email</th>
                            <th>Blood Group</th>
                            <th>Zila</th>
                            <th>Upazila</th>
                            <th>Status</th>
                            @auth
                                @if(auth()->user()->hasRole('super-admin'))
                                    <th class="text-end">Actions</th>
                                @endif
                            @endauth
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donorRequests as $donorRequest)
                            <tr>
                                <td>{{ $loop->iteration + ($donorRequests->currentPage() - 1) * $donorRequests->perPage() }}</td>
                                <td>{{ $donorRequest->name }}</td>
                                <td>{{ $donorRequest->phone_number }}</td>
                                <td>{{ $donorRequest->email ?? '-' }}</td>
                                <td>{{ $donorRequest->donar?->blood_group ?? '-' }}</td>
                                <td>{{ $donorRequest->zila->name ?? '-' }}</td>
                                <td>{{ $donorRequest->upazila->name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-warning">{{ ucfirst($donorRequest->donar->status ?? 'pending') }}</span>
                                </td>
                                @auth
                                    @if(auth()->user()->hasRole('super-admin'))
                                        <td class="text-end">
                                            <form action="{{ route('donar.update-status', $donorRequest->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Change donor status?')">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                    <option value="pending" {{ ($donorRequest->donar->status ?? 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="approved" {{ ($donorRequest->donar->status ?? 'pending') == 'approved' ? 'selected' : '' }}>Approved</option>
                                                    <option value="rejected" {{ ($donorRequest->donar->status ?? 'pending') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                            </form>
                                            <a href="{{ route('donar.show', $donorRequest->id) }}" class="btn btn-sm btn-outline-info ms-2"><i class="bi bi-eye"></i></a>
                                        </td>
                                    @endif
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center p-4 text-muted">No donor requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($donorRequests->hasPages())
                <div class="card-footer">
                    {{ $donorRequests->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

