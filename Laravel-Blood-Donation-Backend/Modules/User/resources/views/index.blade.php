@extends('dashboard::components.layouts.dashboard')

@push('styles')
<link href="{{ asset('css/modern-management.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4">
	<!-- Success/Error Messages -->
	@if(session('success'))
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	@endif

	<!-- Statistics Cards -->
	<div class="row g-3 mb-4">
		<div class="col-md-3 col-sm-6">
			<div class="card stat-card-modern text-white" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
				<div class="card-body p-3">
					<div class="d-flex align-items-center">
						<div class="flex-grow-1">
							<div class="stat-value">{{ $stats['total'] }}</div>
							<div class="stat-label">Total Users</div>
						</div>
						<div class="stat-icon">
							<i class="bi bi-people-fill"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6">
			<div class="card stat-card-modern text-white" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
				<div class="card-body p-3">
					<div class="d-flex align-items-center">
						<div class="flex-grow-1">
							<div class="stat-value">{{ $stats['donors'] }}</div>
							<div class="stat-label">Donors</div>
						</div>
						<div class="stat-icon">
							<i class="bi bi-heart-fill"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6">
			<div class="card stat-card-modern text-white" style="background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);">
				<div class="card-body p-3">
					<div class="d-flex align-items-center">
						<div class="flex-grow-1">
							<div class="stat-value">{{ $stats['admins'] }}</div>
							<div class="stat-label">Admins</div>
						</div>
						<div class="stat-icon">
							<i class="bi bi-shield-check"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-3 col-sm-6">
			<div class="card stat-card-modern text-white" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
				<div class="card-body p-3">
					<div class="d-flex align-items-center">
						<div class="flex-grow-1">
							<div class="stat-value">{{ $stats['super_admins'] }}</div>
							<div class="stat-label">Super Admins</div>
						</div>
						<div class="stat-icon">
							<i class="bi bi-shield-fill-check"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Filters Card -->
	<div class="card filter-card-modern mb-3">
		<div class="card-body p-3">
			<form method="GET" action="{{ route('users.index') }}" id="filterForm">
				<div class="row g-3">
					<!-- Search -->
					<div class="col-md-4">
						<div class="input-group input-group-modern">
							<span class="input-group-text"><i class="bi bi-search"></i></span>
							<input type="text" name="search" class="form-control" placeholder="Search by name, phone, email..." value="{{ request('search') }}">
						</div>
					</div>

					<!-- Role Filter -->
					<div class="col-md-2">
						<select name="role" class="form-select form-select-sm">
							<option value="">All Roles</option>
							@foreach($roles as $role)
							<option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
							@endforeach
						</select>
					</div>

					<!-- Gender Filter -->
					<div class="col-md-2">
						<select name="gender" class="form-select form-select-sm">
							<option value="">All Genders</option>
							<option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
							<option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
						</select>
					</div>

					<!-- Action Buttons -->
					<div class="col-md-4">
						<div class="d-flex gap-2">
							<button type="submit" class="btn btn-success btn-sm flex-grow-1">
								<i class="bi bi-funnel me-1"></i>Filter
							</button>
							<a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
								<i class="bi bi-arrow-clockwise"></i>
							</a>
						</div>
					</div>
				</div>

				<!-- Location Filters -->
				@if($users->count() > 0)
				<div class="row g-3 mt-2">
					<div class="col-md-4">
						<select name="zila_id" id="filterZila" class="form-select form-select-sm">
							<option value="">All Districts</option>
							@foreach($zilas as $zila)
							<option value="{{ $zila->id }}" {{ request('zila_id') == $zila->id ? 'selected' : '' }}>
								{{ $zila->name }}
							</option>
							@endforeach
						</select>
					</div>

					<div class="col-md-4">
						<select name="upazila_id" id="filterUpazila" class="form-select form-select-sm">
							<option value="">All Upazilas</option>
							@if(request('zila_id'))
								@foreach($upazilas->where('zila_id', request('zila_id')) as $upazila)
								<option value="{{ $upazila->id }}" {{ request('upazila_id') == $upazila->id ? 'selected' : '' }}>
									{{ $upazila->name }}
								</option>
								@endforeach
							@endif
						</select>
					</div>

					<div class="col-md-4">
						<a href="{{ route('users.create') }}" class="btn btn-success btn-sm w-100">
							<i class="bi bi-plus-circle me-1"></i>Add New User
						</a>
					</div>
				</div>
				@endif
			</form>
		</div>
	</div>

	<!-- Users Table -->
	<div class="modern-table-wrapper">
		<div class="modern-card-header d-flex justify-content-between align-items-center">
			<h5 class="mb-0"><i class="bi bi-people me-2"></i>Users ({{ $stats['total'] }} total, {{ $users->total() }} showing)</h5>
		</div>

		<div class="table-responsive">
			<table class="table modern-table mb-0">
					<thead>
						<tr>
							<th>Name</th>
							<th>Phone</th>
							<th>Email</th>
							<th>Role</th>
							<th>District</th>
							<th>Upazila</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						@forelse($users as $user)
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="avatar-modern me-2">
										{{ strtoupper(substr($user->name, 0, 2)) }}
									</div>
									<span class="fw-semibold">{{ $user->name }}</span>
								</div>
							</td>
							<td>
								<i class="bi bi-telephone me-1"></i>
								{{ $user->phone_number }}
							</td>
							<td>
								<i class="bi bi-envelope me-1"></i>
								{{ $user->email ?? 'N/A' }}
							</td>
							<td>
								@foreach($user->roles as $role)
									@if($role->name == 'super-admin')
										<span class="badge bg-danger">Super Admin</span>
									@elseif($role->name == 'admin')
										<span class="badge bg-warning">Admin</span>
									@elseif($role->name == 'donor')
										<span class="badge bg-info">Donor</span>
									@else
										<span class="badge bg-secondary">{{ ucfirst($role->name) }}</span>
									@endif
								@endforeach
							</td>
							<td>{{ $user->zila->name ?? 'N/A' }}</td>
							<td>{{ $user->upazila->name ?? 'N/A' }}</td>

							<td>
								<div class="btn-group btn-group-sm action-buttons-modern">
									<a href="{{ route('users.show', $user->id) }}" class="btn btn-outline-info">
										<i class="bi bi-eye"></i>
									</a>
									<a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary">
										<i class="bi bi-pencil"></i>
									</a>
									<form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-outline-danger">
											<i class="bi bi-trash"></i>
										</button>
									</form>
								</div>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="9" class="empty-state-modern">
								<i class="bi bi-inbox d-block mb-2"></i>
								<p class="text-muted">No users found</p>
							</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>

			<!-- Pagination -->
			@if($users->hasPages())
			<div class="card-footer border-top">
				<div class="d-flex justify-content-center">
					{{ $users->links('pagination::bootstrap-5') }}
				</div>
			</div>
			@endif
		</div>
	</div>
</div>

@push('scripts')
<script>
	const allUpazilas = @json($upazilas);

	// Dynamic upazila loading based on zila selection
	// Dynamic upazila loading based on zila selection
	const filterZila = document.getElementById('filterZila');
	if (filterZila) {
		filterZila.addEventListener('change', function() {
			const zilaId = this.value;
			const upazilaSelect = document.getElementById('filterUpazila');

			upazilaSelect.innerHTML = '<option value="">All Upazilas</option>';

			allUpazilas.forEach(function(upazila) {
				if (upazila.zila_id == zilaId) {
					const option = document.createElement('option');
					option.value = upazila.id;
					option.textContent = upazila.name;
					upazilaSelect.appendChild(option);
				}
			});
		});
	}
</script>
@endpush
@endsection
