@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Edit Hero Slider</h2>
					<p class="text-muted mb-0">Update hero slider information</p>
				</div>
				<a href="{{ route('hero-sliders.index') }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Sliders
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8 col-xl-6 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Hero Slider</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('hero-sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
						@csrf
						@method('PUT')

						<!-- Current Image Preview -->
						@if($slider->image)
						<div class="mb-4">
							<label class="form-label fw-semibold">Current Image</label>
							<div class="border rounded p-3 text-center">
								<img src="{{ asset('storage/' . $slider->image) }}" alt="Current Slider"
									class="img-fluid rounded" style="max-height: 300px;">
							</div>
						</div>
						@endif

						<!-- New Image Upload -->
						<div class="mb-4">
							<label class="form-label fw-semibold">Update Image</label>
							<div class="border rounded p-3 text-center" style="background-color: #f8f9fa;">
								<input type="file" name="image" id="imageInput"
									class="form-control @error('image') is-invalid @enderror"
									accept="image/*" onchange="previewImage(this)">
								@error('image')
									<small class="text-danger d-block mt-2">{{ $message }}</small>
								@enderror
								<div id="imagePreview" class="mt-3" style="display: none;">
									<img id="previewImg" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
								</div>
							</div>
							<small class="text-muted">Leave empty to keep current image. Supported formats: JPEG, PNG, JPG, GIF. Max size: 5MB</small>
						</div>

						<!-- Order -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Display Order</label>
							<input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
								placeholder="Enter order number (lower numbers appear first)"
								value="{{ old('order', $slider->order) }}" min="0">
							@error('order')
								<small class="text-danger">{{ $message }}</small>
							@enderror
							<small class="text-muted">Lower numbers appear first.</small>
						</div>

						<!-- Location -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Location (Optional)</h6>
						<p class="text-muted small mb-3">Leave empty for global slider. Select location to show this slider to specific area.</p>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">District (Zila)</label>
								<select name="zila_id" id="zila_id" class="form-select @error('zila_id') is-invalid @enderror">
									<option value="">-- Select District (Global) --</option>
									@foreach($zilas as $zila)
									<option value="{{ $zila->id }}" {{ old('zila_id', $slider->zila_id) == $zila->id ? 'selected' : '' }}>
										{{ $zila->name }}
									</option>
									@endforeach
								</select>
								@error('zila_id')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Upazila</label>
								<select name="upazila_id" id="upazila_id" class="form-select @error('upazila_id') is-invalid @enderror">
									<option value="">-- Select Upazila --</option>
								</select>
								@error('upazila_id')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<!-- Active Status -->
						<div class="mb-3">
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" name="is_active" id="is_active"
									value="1" {{ old('is_active', $slider->is_active) ? 'checked' : '' }}>
								<label class="form-check-label" for="is_active">
									Active (Image will be visible in the slider)
								</label>
							</div>
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2 mt-4">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-check-circle me-2"></i>Update Hero Slider
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

@push('scripts')
<script>
	const allUpazilas = @json($upazilas);
	const currentZilaId = @json(old('zila_id', $slider->zila_id));
	const currentUpazilaId = @json(old('upazila_id', $slider->upazila_id));

	function previewImage(input) {
		const preview = document.getElementById('imagePreview');
		const previewImg = document.getElementById('previewImg');

		if (input.files && input.files[0]) {
			const reader = new FileReader();

			reader.onload = function(e) {
				previewImg.src = e.target.result;
				preview.style.display = 'block';
			}

			reader.readAsDataURL(input.files[0]);
		} else {
			preview.style.display = 'none';
		}
	}

	function filterUpazilas(zilaId) {
		const upazilaSelect = document.getElementById('upazila_id');
		upazilaSelect.innerHTML = '<option value="">-- Select Upazila --</option>';

		if (zilaId) {
			allUpazilas.forEach(function(upazila) {
				if (upazila.zila_id == zilaId) {
					const option = document.createElement('option');
					option.value = upazila.id;
					option.textContent = upazila.name;
					if (currentUpazilaId && upazila.id == currentUpazilaId) {
						option.selected = true;
					}
					upazilaSelect.appendChild(option);
				}
			});
		}
	}

	document.getElementById('zila_id').addEventListener('change', function() {
		filterUpazilas(this.value);
	});

	if (currentZilaId) {
		filterUpazilas(currentZilaId);
	}
</script>
@endpush
@endsection

