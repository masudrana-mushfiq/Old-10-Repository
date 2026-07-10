@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Hero Slider</h2>
					<p class="text-muted mb-0">Manage hero slider images</p>
				</div>
				<a href="{{ route('hero-sliders.create') }}" class="btn btn-success">
					<i class="bi bi-plus-circle me-2"></i>Add New Slider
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

	<!-- Hero Sliders Grid -->
	<div class="row" id="slidersContainer">
		@forelse($sliders as $slider)
		<div class="col-md-4 mb-4 slider-item" data-id="{{ $slider->id }}">
			<div class="card shadow-sm border-0 h-100">
				<div class="card-body p-0">
					<!-- Image Preview -->
					<div class="position-relative" style="height: 250px; overflow: hidden;">
						@if($slider->image)
						<img src="{{ asset('storage/' . $slider->image) }}" alt="Hero Slider"
							class="w-100 h-100" style="object-fit: cover;">
						@else
						<div class="d-flex align-items-center justify-content-center h-100 bg-light">
							<i class="bi bi-image fs-1 text-muted"></i>
						</div>
						@endif

						<!-- Status Badge -->
						<span class="position-absolute top-0 end-0 m-2">
							@if($slider->is_active)
							<span class="badge bg-success">Active</span>
							@else
							<span class="badge bg-secondary">Inactive</span>
							@endif
						</span>
					</div>

					<!-- Card Footer -->
					<div class="card-footer bg-white">
						<div class="mb-2">
							<small class="text-muted d-block">
								<i class="bi bi-sort-numeric-down"></i> Order: {{ $slider->order }}
							</small>
							@if($slider->zila || $slider->upazila)
							<small class="text-muted d-block">
								<i class="bi bi-geo-alt"></i>
								@if($slider->upazila)
									{{ $slider->upazila->name }}, {{ $slider->zila->name }}
								@elseif($slider->zila)
									{{ $slider->zila->name }}
								@endif
							</small>
							@else
							<small class="text-info d-block">
								<i class="bi bi-globe"></i> Global Slider
							</small>
							@endif
						</div>
						<div class="d-flex justify-content-end">
							<div class="btn-group btn-group-sm">
								<a href="{{ route('hero-sliders.edit', $slider->id) }}"
									class="btn btn-outline-primary" title="Edit">
									<i class="bi bi-pencil"></i>
								</a>
								<button type="button" class="btn btn-outline-danger"
									onclick="deleteSlider({{ $slider->id }})" title="Delete">
									<i class="bi bi-trash"></i>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		@empty
		<div class="col-12">
			<div class="card shadow-sm border-0">
				<div class="card-body text-center py-5">
					<i class="bi bi-image fs-1 text-muted d-block mb-3"></i>
					<h5 class="text-muted">No Hero Sliders Found</h5>
					<p class="text-muted mb-4">Get started by adding your first hero slider image.</p>
					<a href="{{ route('hero-sliders.create') }}" class="btn btn-success">
						<i class="bi bi-plus-circle me-2"></i>Add New Slider
					</a>
				</div>
			</div>
		</div>
		@endforelse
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
				<p>Are you sure you want to delete this hero slider? This action cannot be undone.</p>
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
	function deleteSlider(id) {
		const form = document.getElementById('deleteForm');
		form.action = `/hero-sliders/${id}`;
		const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
		modal.show();
	}
</script>
@endpush
@endsection

