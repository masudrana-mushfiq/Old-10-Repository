@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">App Versions</h2>
					<p class="text-muted mb-0">Manage app versions and APK files</p>
				</div>
				<a href="{{ route('app-versions.create') }}" class="btn btn-success">
					<i class="bi bi-plus-circle me-2"></i>Upload New Version
				</a>
			</div>
		</div>
	</div>

	<!-- Success/Error Messages -->
	@if(session('success'))
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	@endif

	@if(session('error'))
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
	</div>
	@endif

	<!-- Platform Filter -->
	<div class="card shadow-sm border-0 mb-3">
		<div class="card-body p-3">
			<div class="btn-group" role="group">
				<a href="{{ route('app-versions.index', ['platform' => 'android']) }}"
					class="btn {{ $platform == 'android' ? 'btn-primary' : 'btn-outline-primary' }}">
					<i class="bi bi-android me-2"></i>Android
				</a>
				<a href="{{ route('app-versions.index', ['platform' => 'ios']) }}"
					class="btn {{ $platform == 'ios' ? 'btn-primary' : 'btn-outline-primary' }}">
					<i class="bi bi-apple me-2"></i>iOS
				</a>
			</div>
		</div>
	</div>

	<!-- Versions Table -->
	<div class="card shadow-sm border-0">
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover mb-0">
					<thead class="table-light">
						<tr>
							<th>Version</th>
							<th>Version Code</th>
							<th>Platform</th>
							<th>Device ABI</th>
							<th>Location</th>
							<th>Update Type</th>
							<th>File Size</th>
							<th>Status</th>
							<th>Created</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
						@forelse($versions as $version)
						<tr>
							<td>
								<strong>{{ $version->version }}</strong>
								@if($version->is_active)
									<span class="badge bg-success ms-2">Active</span>
								@else
									<span class="badge bg-secondary ms-2">Inactive</span>
								@endif
							</td>
							<td><code>{{ $version->version_code }}</code></td>
							<td>
								@if($version->platform == 'android')
									<i class="bi bi-android text-success"></i> Android
								@else
									<i class="bi bi-apple"></i> iOS
								@endif
							</td>
							<td>
								@if($version->device_abi)
									<small class="badge bg-warning text-dark">
										<i class="bi bi-cpu"></i> {{ $version->device_abi }}
									</small>
								@else
									<small class="text-muted">
										<i class="bi bi-globe"></i> Global
									</small>
								@endif
							</td>
							<td>
								@if($version->upazila)
									<small class="text-info">
										<i class="bi bi-geo-alt"></i> {{ $version->upazila->name }}, {{ $version->zila->name ?? '' }}
									</small>
								@elseif($version->zila)
									<small class="text-primary">
										<i class="bi bi-geo-alt"></i> {{ $version->zila->name }}
									</small>
								@else
									<small class="text-success">
										<i class="bi bi-globe"></i> Global
									</small>
								@endif
							</td>
							<td>
								@if($version->update_type == 'force')
									<span class="badge bg-danger">Force Update</span>
								@else
									<span class="badge bg-info">Optional</span>
								@endif
							</td>
							<td>
								@if($version->file_size)
									{{ number_format($version->file_size / 1048576, 2) }} MB
								@else
									<span class="text-muted">-</span>
								@endif
							</td>
							<td>
								@if($version->is_active)
									<span class="badge bg-success">Active</span>
								@else
									<span class="badge bg-secondary">Inactive</span>
								@endif
							</td>
							<td>
								<small class="text-muted">{{ $version->created_at->format('M d, Y') }}</small>
							</td>
							<td>
								<div class="btn-group btn-group-sm">
									<a href="{{ $version->download_url }}" target="_blank"
										class="btn btn-outline-primary" title="Download">
										<i class="bi bi-download"></i>
									</a>
									<a href="{{ route('app-versions.edit', $version->id) }}"
										class="btn btn-outline-secondary" title="Edit">
										<i class="bi bi-pencil"></i>
									</a>
									<button type="button" class="btn btn-outline-danger"
										onclick="deleteVersion({{ $version->id }})" title="Delete">
										<i class="bi bi-trash"></i>
									</button>
								</div>
							</td>
						</tr>
						@empty
						<tr>
							<td colspan="10" class="text-center py-5">
								<i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
								<h5 class="text-muted">No App Versions Found</h5>
								<p class="text-muted mb-4">Get started by uploading your first APK file.</p>
								<a href="{{ route('app-versions.create') }}" class="btn btn-success">
									<i class="bi bi-plus-circle me-2"></i>Upload New Version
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Confirm Delete</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
				<p>Are you sure you want to delete this app version? This will also delete the APK file. This action cannot be undone.</p>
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
	function deleteVersion(id) {
		const form = document.getElementById('deleteForm');
		form.action = `/app-versions/${id}`;
		const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
		modal.show();
	}
</script>
@endpush
@endsection

