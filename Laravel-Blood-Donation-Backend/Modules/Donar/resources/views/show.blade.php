@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Donar Details</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('donar.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to list
            </a>
            <a href="{{ route('donar.edit', $donar->id ?? 0) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted">Name</div>
                    <div class="fw-semibold">{{ $donar->name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Phone</div>
                    <div class="fw-semibold">{{ $donar->phone_number ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Blood Group</div>
                    <div class="fw-semibold">{{ $donar->donar->blood_group ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Gender</div>
                    <div class="fw-semibold">{{ ucfirst($donar->gender ?? '-') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Zila</div>
                    <div class="fw-semibold">{{ $donar->zila->name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Upazila</div>
                    <div class="fw-semibold">{{ $donar->upazila->name ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Status</div>
                    <div class="fw-semibold">
                        @php($status = $donar->donar->status ?? 'pending')
                        @if($status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($status) }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Available</div>
                    <div class="fw-semibold">
                        @if(($donar->donar->available ?? false))
                            <span class="badge bg-success">Yes</span>
                        @else
                            <span class="badge bg-secondary">No</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Last Donated</div>
                    <div class="fw-semibold">{{ optional($donar->donar->last_donated_at ?? null)->format('Y-m-d') ?? '-' }}</div>
                </div>
                 <div class="col-md-4">
                    <div class="mb-2 text-muted">Profile Image</div>
                    @if(!empty($donar->donar?->donar_profile_image))
                    <img src="{{ asset('storage/' . $donar->donar->donar_profile_image) }}" alt="Donor Image"
                        class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">
                    @endif
                </div>
                <div class="col-12">
                    <div class="text-muted">Notes</div>
                    <div class="fw-semibold">{{ $donar->notes ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

