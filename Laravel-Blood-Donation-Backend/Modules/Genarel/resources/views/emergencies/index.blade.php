@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Emergency Contacts</h2>
					<p class="text-muted mb-0">Manage emergency contact numbers by Upazila</p>
				</div>
				<a href="{{ route('emergencies.create') }}" class="btn btn-success">
					<i class="bi bi-plus-circle me-2"></i>Add New Emergency Contact
				</a>
			</div>
		</div>
	</div>

	<!-- Success Message -->
	@if(session('success'))
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	@endif

	<!-- Search and Filter -->
	<div class="card shadow-sm border-0 mb-4">
		<div class="card-body">
			<form method="GET" action="{{ route('emergencies.index') }}" class="row g-3">
				<div class="col-md-4">
					<label class="form-label">Search</label>
					<input type="text" name="search" class="form-control"
						placeholder="Search by upazila or phone numbers..."
						value="{{ request('search') }}">
				</div>
				<div class="col-md-4">
					<label class="form-label">Filter by Upazila</label>
					<select name="upazila_id" class="form-select">
						<option value="">All Upazilas</option>
						@foreach($upazilas as $upazila)
						<option value="{{ $upazila->id }}" {{ request('upazila_id') == $upazila->id ? 'selected' : '' }}>
							{{ $upazila->name }}
						</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-4 d-flex align-items-end">
					<button type="submit" class="btn btn-primary me-2">
						<i class="bi bi-search me-2"></i>Search
					</button>
					<a href="{{ route('emergencies.index') }}" class="btn btn-secondary">
						<i class="bi bi-x-circle me-2"></i>Clear
					</a>
				</div>
			</form>
		</div>
	</div>

	<!-- Emergency Contacts Table -->
	<div class="card shadow-sm border-0">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-hover align-middle">
					<thead class="table-light">
						<tr>
							<th>#</th>
							<th>Upazila</th>
							<th><i class="bi bi-fire me-1 text-danger"></i>Fire Service</th>
							<th><i class="bi bi-shield-check me-1 text-primary"></i>Police</th>
							<th><i class="bi bi-hospital me-1 text-success"></i>Hospital</th>
							<th>Created At</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						@forelse($emergencies as $emergency)
						<tr>
							<td>{{ $emergency->id }}</td>
							<td>
								<strong>{{ $emergency->upazila->name }}</strong>
								@if($emergency->upazila->bn_name)
								<br><small class="text-muted">{{ $emergency->upazila->bn_name }}</small>
								@endif
							</td>
							<td>
								@if($emergency->fire_service_number)
								<a href="tel:{{ $emergency->fire_service_number }}" class="text-danger text-decoration-none">
									<i class="bi bi-telephone me-1"></i>{{ $emergency->fire_service_number }}
								</a>
								@else
								<span class="text-muted">-</span>
								@endif
							</td>
							<td>
								@if($emergency->police_number)
								<a href="tel:{{ $emergency->police_number }}" class="text-primary text-decoration-none">
									<i class="bi bi-telephone me-1"></i>{{ $emergency->police_number }}
								</a>
								@else
								<span class="text-muted">-</span>
								@endif
							</td>
							<td>
								@if($emergency->hospital_number)
								<a href="tel:{{ $emergency->hospital_number }}" class="text-success text-decoration-none">
									<i class="bi bi-telephone me-1"></i>{{ $emergency->hospital_number }}
								</a>
								@else
								<span class="text-muted">-</span>
								@endif
							</td>
							<td>
								<small class="text-muted">
									{{ $emergency->created_at->format('M d, Y') }}
								</small>
							</td>
							<td>
								<div class="btn-group btn-group-sm">
									<a href="{{ route('emergencies.edit', $emergency->id) }}"
										class="btn btn-outline-primary" title="Edit">
										<i class="bi bi-pencil"></i>
									</a>
									<button type="button" class="btn btn-outline-danger"
										onclick="deleteEmergency({{ $emergency->id }})" title="Delete">
										<i class="bi bi-trash"></i>
									</button>
								</div>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="7" class="text-center py-5">
								<i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
								<h5 class="text-muted">No Emergency Contacts Found</h5>
								<p class="text-muted mb-4">Get started by adding emergency contacts for an upazila.</p>
								<a href="{{ route('emergencies.create') }}" class="btn btn-success">
									<i class="bi bi-plus-circle me-2"></i>Add New Emergency Contact
								</a>
							</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>

			<!-- Pagination -->
			@if($emergencies->hasPages())
			<div class="d-flex justify-content-center mt-4">
				{{ $emergencies->links() }}
			</div>
			@endif
		</div>
	</div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Confirm Delete</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<p>Are you sure you want to delete this emergency contact? This action cannot be undone.</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<form id="deleteForm" method="POST" style="display: inline;">
					@csrf
					@method('DELETE')
					<button type="submit" class="btn btn-danger">Delete</button>
				</form>
			</div>
		</div>
	</div>
</div>

@push('scripts')
<script>
	function deleteEmergency(id) {
		const form = document.getElementById('deleteForm');
		form.action = `/emergencies/${id}`;
		const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
		modal.show();
	}
</script>
@endpush
@endsection

