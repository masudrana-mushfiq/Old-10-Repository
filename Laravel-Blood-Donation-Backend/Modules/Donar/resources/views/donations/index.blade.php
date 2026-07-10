@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h4 m-0"><i class="bi bi-droplet me-2"></i>All Donations</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-droplet text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Total Donations</h6>
                            <h4 class="mb-0 fw-bold">{{ $stats['total'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <i class="bi bi-clock text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Pending</h6>
                            <h4 class="mb-0 fw-bold">{{ $stats['pending'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-3">
                                <i class="bi bi-gear text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Processing</h6>
                            <h4 class="mb-0 fw-bold">{{ $stats['processing'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="bi bi-check-circle text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 text-muted small">Completed</h6>
                            <h4 class="mb-0 fw-bold">{{ $stats['completed'] }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('donations.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Donor</label>
                    <select name="donar_id" class="form-select form-select-sm">
                        <option value="">All Donors</option>
                        @foreach($donors as $donor)
                            <option value="{{ $donor['id'] }}" {{ request('donar_id') == $donor['id'] ? 'selected' : '' }}>
                                {{ $donor['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Upazila</label>
                    <select name="upazila_id" class="form-select form-select-sm">
                        <option value="">All Upazilas</option>
                        @foreach($upazilas as $upazila)
                            <option value="{{ $upazila->id }}" {{ request('upazila_id') == $upazila->id ? 'selected' : '' }}>
                                {{ $upazila->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Search</label>
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Donor name or phone..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                        @if(request()->anyFilled(['status', 'donar_id', 'upazila_id', 'search']))
                            <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Donations Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Donor</th>
                            <th>Patient</th>
                            <th>Blood Group</th>
                            <th>Donation Date</th>
                            <th>Hospital</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $donation)
                            <tr>
                                <td>{{ $loop->iteration + ($donations->currentPage() - 1) * $donations->perPage() }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $donation->donar->user->name ?? 'Unknown' }}</strong>
                                        @if($donation->donar->user->phone_number ?? null)
                                            <br><small class="text-muted">{{ $donation->donar->user->phone_number }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    {{ $donation->recipient_name ?? ($donation->bloodRequest->patient_name ?? '-') }}
                                </td>
                                <td>
                                    <span class="badge bg-danger">{{ $donation->donar->blood_group ?? '-' }}</span>
                                </td>
                                <td>{{ $donation->donation_date ? \Carbon\Carbon::parse($donation->donation_date)->format('M d, Y') : '-' }}</td>
                                <td>{{ $donation->hospital_name ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'processing' => 'info',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $color = $statusColors[$donation->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ ucfirst($donation->status) }}</span>
                                </td>
                                <td class="text-end">
                                    @if(auth()->user()->hasRole('super-admin'))
                                        <form action="{{ route('donations.update-status', $donation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Change donation status?')">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                                                <option value="pending" {{ $donation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="processing" {{ $donation->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="completed" {{ $donation->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                <option value="cancelled" {{ $donation->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                            </select>
                                        </form>
                                    @else
                                        <span class="text-muted small">No actions</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center p-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    No donations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($donations->hasPages())
                <div class="card-footer">
                    {{ $donations->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show success message
            alert('{{ session('success') }}');
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show error message
            alert('{{ session('error') }}');
        });
    </script>
@endif
@endsection

