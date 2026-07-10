@extends('dashboard::components.layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-left">
            <h2>Welcome back, {{ $user->name }}!</h2>
            <p>Here's what's happening with your blood donation system today</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="text-end me-3">
                <div class="fw-semibold">{{ $user->name }}</div>
                <small class="text-muted">{{ $user->email }}</small>
            </div>
            <div class="user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon stat-icon-primary">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value text-primary">{{ $stats['total_users'] }}</div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon stat-icon-success">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <div class="stat-value text-success">{{ $stats['total_blood_requests'] }}</div>
                <div class="stat-label">Blood Requests</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon stat-icon-warning">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-value text-warning">{{ $stats['pending_requests'] }}</div>
                <div class="stat-label">Pending Requests</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon stat-icon-danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="stat-value text-danger">{{ $stats['urgent_requests'] }}</div>
                <div class="stat-label">Urgent Requests</div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon stat-icon-primary">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="stat-value text-info">{{ $stats['donors'] }}</div>
                <div class="stat-label">Donors</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon stat-icon-success">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-value text-success">{{ $stats['fulfilled_requests'] }}</div>
                <div class="stat-label">Fulfilled</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon stat-icon-warning">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="stat-value text-warning">{{ $stats['approved_requests'] }}</div>
                <div class="stat-label">Approved</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon stat-icon-info">
                    <i class="bi bi-bell"></i>
                </div>
                <div class="stat-value text-info">{{ $stats['total_reminders'] }}</div>
                <div class="stat-label">Reminders</div>
            </div>
        </div>
    </div>

    <!-- Recent Users and Locations -->
    <div class="row g-4">
        <!-- Recent Users -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <h4><i class="bi bi-people"></i>Recent Users</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th class="d-none d-md-table-cell">Location</th>
                                <th class="d-none d-lg-table-cell">Joined</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUsers as $recentUser)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.875rem;">
                                            {{ strtoupper(substr($recentUser->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $recentUser->name }}</div>
                                            <small class="text-muted d-md-none">{{ $recentUser->created_at->format('M d') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 150px;">{{ $recentUser->email }}</div>
                                </td>
                                <td>
                                    @php
                                        $roles = $recentUser->getRoleNames();
                                    @endphp
                                    @if($roles->count() > 0)
                                        @foreach($roles as $role)
                                            <span class="badge bg-primary badge-custom">{{ ucfirst($role) }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-secondary badge-custom">User</span>
                                    @endif
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if($recentUser->upazila)
                                        {{ $recentUser->upazila->name }}
                                    @elseif($recentUser->zila)
                                        {{ $recentUser->zila->name }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td class="d-none d-lg-table-cell">{{ $recentUser->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No recent users</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Location Stats -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="content-card-header">
                    <h4><i class="bi bi-geo-alt"></i>Locations</h4>
                </div>
                <div class="d-grid gap-2">
                    <div class="stat-card stat-card-primary mb-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-value" style="font-size: 2rem;">{{ $totalZilas }}</div>
                                <div class="stat-label">Zilas</div>
                            </div>
                            <div class="stat-icon stat-icon-primary" style="width: 50px; height: 50px;">
                                <i class="bi bi-map"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card stat-card-success mb-0">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="stat-value" style="font-size: 2rem;">{{ $totalUpazilas }}</div>
                                <div class="stat-label">Upazilas</div>
                            </div>
                            <div class="stat-icon stat-icon-success" style="width: 50px; height: 50px;">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- All Zilas Table -->
    <div class="row g-4">
        <div class="col-12">
            <div class="content-card">
                <div class="content-card-header">
                    <h4><i class="bi bi-map"></i>All Zilas (64 Districts)</h4>
                    <span class="badge bg-primary" style="font-size: 0.875rem; padding: 0.5rem 1rem;">{{ $zilas->count() }} Districts</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Zila Name</th>
                                <th>Bangla Name</th>
                                <th class="d-none d-md-table-cell">Upazilas</th>
                                <th class="d-none d-lg-table-cell">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($zilas as $index => $zila)
                            <tr>
                                <td><span class="badge bg-light text-dark">{{ $index + 1 }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-geo-alt-fill text-success me-2"></i>
                                        <span class="fw-semibold">{{ $zila->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $zila->bn_name ?? 'N/A' }}</td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge bg-success">{{ $zila->upazilas_count ?? 0 }}</span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <span class="badge bg-success">Active</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No zilas found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Blood Requests & Locations -->
    <div class="row mt-4 g-4">
        <!-- Recent Blood Requests -->
        <div class="col-lg-8">
            <div class="content-card">
                <div class="content-card-header">
                    <h4><i class="bi bi-heart-pulse"></i>Recent Blood Requests</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Blood Group</th>
                                <th>Units</th>
                                <th>Urgency</th>
                                <th>Status</th>
                                <th>Location</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRequests as $request)
                            <tr>
                                <td>{{ $request->patient_name }}</td>
                                <td><span class="badge bg-danger badge-custom">{{ $request->blood_group_needed }}</span></td>
                                <td>{{ $request->units_needed }}</td>
                                <td>
                                    @if($request->urgency == 'urgent')
                                        <span class="badge bg-danger badge-custom">Urgent</span>
                                    @else
                                        <span class="badge bg-warning badge-custom">{{ ucfirst($request->urgency) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($request->status == 'pending')
                                        <span class="badge bg-warning badge-custom">Pending</span>
                                    @elseif($request->status == 'approved')
                                        <span class="badge bg-success badge-custom">Approved</span>
                                    @elseif($request->status == 'fulfilled')
                                        <span class="badge bg-info badge-custom">Fulfilled</span>
                                    @else
                                        <span class="badge bg-secondary badge-custom">{{ ucfirst($request->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($request->upazila)
                                        {{ $request->upazila->name }}
                                    @elseif($request->zila)
                                        {{ $request->zila->name }}
                                    @else
                                        N/A
                                    @endif
                                </td>
                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No blood requests yet</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Locations -->
        <div class="col-lg-4">
            <div class="content-card">
                <div class="content-card-header">
                    <h4><i class="bi bi-geo-alt-fill"></i>Top Upazilas</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Upazila</th>
                                <th>Zila</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upazilas as $upazila)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-geo-alt text-primary me-2"></i>
                                        {{ $upazila->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $upazila->zila->name ?? 'N/A' }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted">No locations</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
