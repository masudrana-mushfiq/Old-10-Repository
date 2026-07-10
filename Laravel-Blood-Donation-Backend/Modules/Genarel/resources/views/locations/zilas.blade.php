@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">All Districts (Zilas)</h2>
					<p class="text-muted mb-0">Manage all districts in the system</p>
				</div>
				<a href="{{ route('locations.create-zila') }}" class="btn btn-success">
					<i class="bi bi-plus-circle me-2"></i>Add New Zila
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

	<!-- Zilas Table -->
	<div class="card shadow-sm border-0">
		<div class="card-header bg-success text-white">
			<h5 class="mb-0"><i class="bi bi-map me-2"></i>Districts ({{ $zilas->count() }} total)</h5>
		</div>

		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover mb-0">
					<thead>
						<tr>
							<th>ID</th>
							<th>Name (English)</th>
							<th>Name (Bengali)</th>
							<th>Upazilas Count</th>
							<th>Created At</th>
						</tr>
					</thead>
					<tbody>
						@forelse($zilas as $zila)
						<tr>
							<td>{{ $zila->id }}</td>
							<td><strong>{{ $zila->name }}</strong></td>
							<td>{{ $zila->bn_name }}</td>
							<td><span class="badge bg-info">{{ $zila->upazilas_count }}</span></td>
							<td>{{ $zila->created_at->format('M d, Y') }}</td>
						</tr>
						@empty
						<tr>
							<td colspan="5" class="text-center py-4">
								<i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
								<p class="text-muted">No Zilas found. Add your first district!</p>
								<a href="{{ route('locations.create-zila') }}" class="btn btn-sm btn-success">
									<i class="bi bi-plus-circle me-2"></i>Add Zila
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
@endsection

