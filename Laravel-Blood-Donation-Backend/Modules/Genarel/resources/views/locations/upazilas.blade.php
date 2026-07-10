@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">All Upazilas</h2>
					<p class="text-muted mb-0">Manage all upazilas in the system</p>
				</div>
				<a href="{{ route('locations.create-upazila') }}" class="btn btn-success">
					<i class="bi bi-plus-circle me-2"></i>Add New Upazila
				</a>
			</div>
		</div>
	</div>

	<!-- Flash Messages -->
	@if(session('success'))
	<div class="alert alert-success alert-dismissible fade show">
		<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	@endif

	<!-- Filter by Zila -->
	<div class="card shadow-sm border-0 mb-3">
		<div class="card-body p-3">
			<select id="filterZila" class="form-select">
				<option value="">All Districts</option>
				@foreach($zilas as $zila)
				<option value="{{ $zila->id }}">{{ $zila->name }}</option>
				@endforeach
			</select>
		</div>
	</div>

	<!-- Upazilas Table -->
	<div class="card shadow-sm border-0">
		<div class="card-header bg-success text-white">
			<h5 class="mb-0"><i class="bi bi-geo-alt-fill me-2"></i>Upazilas ({{ $upazilas->count() }} total)</h5>
		</div>

		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover mb-0" id="upazilasTable">
					<thead>
						<tr>
							<th>ID</th>
							<th>District</th>
							<th>Name (English)</th>
							<th>Name (Bengali)</th>
							<th>Created At</th>
						</tr>
					</thead>
					<tbody>
						@forelse($upazilas as $upazila)
						<tr data-zila-id="{{ $upazila->zila_id }}">
							<td>{{ $upazila->id }}</td>
							<td><span class="badge bg-primary">{{ $upazila->zila->name }}</span></td>
							<td><strong>{{ $upazila->name }}</strong></td>
							<td>{{ $upazila->bn_name }}</td>
							<td>{{ $upazila->created_at->format('M d, Y') }}</td>
						</tr>
						@empty
						<tr>
							<td colspan="5" class="text-center py-4">
								<i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
								<p class="text-muted">No Upazilas found. Add your first upazila!</p>
								<a href="{{ route('locations.create-upazila') }}" class="btn btn-sm btn-success">
									<i class="bi bi-plus-circle me-2"></i>Add Upazila
								</a>
							</td>
						</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

@push('scripts')
<script>
	document.getElementById('filterZila').addEventListener('change', function() {
		const filterValue = this.value;
		const rows = document.querySelectorAll('#upazilasTable tbody tr');

		rows.forEach(row => {
			if (!filterValue || row.getAttribute('data-zila-id') === filterValue) {
				row.style.display = '';
			} else {
				row.style.display = 'none';
			}
		});
	});
</script>
@endpush
@endsection

