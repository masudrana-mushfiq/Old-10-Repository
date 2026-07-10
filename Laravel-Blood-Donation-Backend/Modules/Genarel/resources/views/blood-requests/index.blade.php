@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Blood Requests</h2>
					<p class="text-muted mb-0">Manage all blood requests in the system</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Statistics Cards -->
	<div class="row mb-4">
		<div class="col-md-3">
			<div class="stat-card stat-card-primary">
				<div class="stat-icon stat-icon-primary">
					<i class="bi bi-heart-pulse"></i>
				</div>
				<div class="stat-value">{{ $stats['total'] }}</div>
				<div class="stat-label">Total Requests</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card stat-card-warning">
				<div class="stat-icon stat-icon-warning">
					<i class="bi bi-clock-history"></i>
				</div>
				<div class="stat-value">{{ $stats['pending'] }}</div>
				<div class="stat-label">Pending</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card stat-card-success">
				<div class="stat-icon stat-icon-success">
					<i class="bi bi-check-circle"></i>
				</div>
				<div class="stat-value">{{ $stats['approved'] }}</div>
				<div class="stat-label">Approved</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card stat-card-danger">
				<div class="stat-icon stat-icon-danger">
					<i class="bi bi-exclamation-triangle"></i>
				</div>
				<div class="stat-value">{{ $stats['urgent'] }}</div>
				<div class="stat-label">Urgent</div>
			</div>
		</div>
	</div>

	<!-- Filters Card -->
	<div class="card shadow-sm border-0 mb-3">
		<div class="card-body p-3">
			<form method="GET" action="{{ route('blood-requests.index') }}" id="filterForm">
				<div class="row g-3">
					<!-- Search -->
					<div class="col-md-4">
						<div class="input-group">
							<span class="input-group-text"><i class="bi bi-search"></i></span>
							<input type="text" name="search" class="form-control" placeholder="Search by name, phone, hospital..." value="{{ request('search') }}">
						</div>
					</div>

					<!-- Status Filter -->
					<div class="col-md-2">
						<select name="status" class="form-select form-select-sm">
							<option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>All Status</option>
							<option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
							<option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
							<option value="fulfilled" {{ request('status') == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
							<option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
						</select>
					</div>

					<!-- Urgency Filter -->
					<div class="col-md-2">
						<select name="urgency" class="form-select form-select-sm">
							<option value="all" {{ request('urgency') == 'all' || !request('urgency') ? 'selected' : '' }}>All Urgency</option>
							<option value="normal" {{ request('urgency') == 'normal' ? 'selected' : '' }}>Normal</option>
							<option value="urgent" {{ request('urgency') == 'urgent' ? 'selected' : '' }}>Urgent</option>
						</select>
					</div>

					<!-- Blood Group Filter -->
					<div class="col-md-2">
						<select name="blood_group" class="form-select form-select-sm">
							<option value="">All Blood Groups</option>
							@foreach($bloodGroups as $bg)
							<option value="{{ $bg }}" {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}</option>
							@endforeach
						</select>
					</div>

					<!-- Action Buttons -->
					<div class="col-md-2">
						<button type="submit" class="btn btn-success btn-sm w-100">
							<i class="bi bi-funnel me-1"></i>Filter
						</button>
					</div>
				</div>

				<!-- Location Filters -->
				@if($requests->count() > 0)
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
						<a href="{{ route('blood-requests.index') }}" class="btn btn-outline-secondary btn-sm w-100">
							<i class="bi bi-arrow-clockwise me-1"></i>Reset Filters
						</a>
					</div>
				</div>
				@endif
			</form>
		</div>
	</div>

	<!-- Blood Requests Table -->
	<div class="card shadow-sm border-0">
		<div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
			<h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i>Blood Requests ({{ $stats['total'] }} total, {{ $requests->total() }} showing)</h5>
		</div>

		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover mb-0" id="requestsTable">
					<thead>
						<tr>
							<th>ID</th>
							<th>Patient</th>
							<th>Blood Group</th>
							<th>Units</th>
							<th>Status</th>
							<th>Change Status</th>
							<th>Urgency</th>
							<th>Location</th>
							<th>Forwarded To</th>
							<th>Contact</th>
							<th>Date</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						@forelse($requests as $request)
						<tr data-status="{{ $request->status }}">
							<td>{{ $request->id }}</td>
							<td>
								<strong>{{ $request->patient_name }}</strong><br>
								<small class="text-muted">{{ $request->hospital_name ?? 'No hospital info' }}</small>
							</td>
							<td>
								<span class="badge bg-danger fs-6">{{ $request->blood_group_needed }}</span>
							</td>
							<td>{{ $request->units_needed }} units</td>
							<td>
								@php
									$statusClass = 'warning';
									if($request->status == 'approved') $statusClass = 'success';
									if($request->status == 'fulfilled') $statusClass = 'info';
								@endphp
								<span class="badge bg-{{ $statusClass }}">{{ ucfirst($request->status) }}</span>
							</td>
							<td>
								<form method="POST" action="{{ route('blood-requests.update-status', $request->id) }}" class="d-inline">
									@csrf
									<select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
										<option value="pending" {{ $request->status == 'pending' ? 'selected' : '' }}>Pending</option>
										<option value="approved" {{ $request->status == 'approved' ? 'selected' : '' }}>Approved</option>
										<option value="fulfilled" {{ $request->status == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
										<option value="cancelled" {{ $request->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
									</select>
								</form>
							</td>
							<td>
								@if($request->urgency == 'urgent')
									<span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i> Urgent</span>
								@else
									<span class="badge bg-secondary">{{ ucfirst($request->urgency) }}</span>
								@endif
							</td>
							<td>
								@if($request->zila && $request->upazila)
									{{ $request->upazila->name }}, {{ $request->zila->name }}
								@elseif($request->zila)
									{{ $request->zila->name }}
								@else
									<span class="text-muted">No location</span>
								@endif
							</td>
							<td>
								@if($request->forward_to && is_array($request->forward_to) && count($request->forward_to) > 0)
									@php
										$forwardedUpazilaNames = [];
										foreach($request->forward_to as $upazilaId) {
											if(isset($forwardedUpazilas[$upazilaId])) {
												$forwardedUpazilaNames[] = $forwardedUpazilas[$upazilaId]->bn_name ?? $forwardedUpazilas[$upazilaId]->name;
											}
										}
									@endphp
									@if(count($forwardedUpazilaNames) > 0)
										@foreach($forwardedUpazilaNames as $name)
											<span class="badge bg-info mb-1 d-inline-block">{{ $name }}</span>
										@endforeach
									@else
										<span class="text-muted">N/A</span>
									@endif
								@else
									<span class="text-muted">Not forwarded</span>
								@endif
							</td>
							<td>
								<i class="bi bi-telephone"></i> {{ $request->contact_phone }}<br>
								@if($request->contact_email)
								<i class="bi bi-envelope"></i> {{ $request->contact_email }}
								@endif
							</td>
							<td>
								{{ $request->created_at->format('M d, Y') }}<br>
								<small class="text-muted">{{ $request->created_at->format('h:i A') }}</small>
							</td>
							<td>
								<div class="btn-group" role="group">
									<a href="{{ route('blood-requests.edit', $request->id) }}" class="btn btn-sm btn-primary" title="Edit">
										<i class="bi bi-pencil-square"></i>
									</a>
									<form method="POST" action="{{ route('blood-requests.destroy', $request->id) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blood request? This action cannot be undone.');">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-sm btn-danger" title="Delete">
											<i class="bi bi-trash"></i>
										</button>
									</form>
								</div>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="12" class="text-center py-4">
								<i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
								<p class="text-muted">No blood requests found</p>
							</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>

		<!-- Pagination -->
		@if($requests->hasPages())
		<div class="card-footer">
			{{ $requests->links() }}
		</div>
		@endif
	</div>
</div>

@push('scripts')
<script>
	const allUpazilas = @json($upazilas);

	// Dynamic upazila loading based on zila selection
	document.getElementById('filterZila').addEventListener('change', function() {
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
</script>
@endpush
@endsection

