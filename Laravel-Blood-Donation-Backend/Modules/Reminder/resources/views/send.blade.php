@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Send Instant Reminder</h2>
					<p class="text-muted mb-0">Send immediate notifications to targeted users</p>
				</div>
				<a href="{{ route('reminders.scheduled.index') }}" class="btn btn-outline-primary">
					<i class="bi bi-calendar-check me-2"></i>View Scheduled
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-success text-white">
					<h5 class="mb-0"><i class="bi bi-bell-fill me-2"></i>Send Notification</h5>
				</div>

				<div class="card-body p-4">
					{{-- Flash Messages --}}
					@if(session('success'))
						<div class="alert alert-success alert-dismissible fade show">
							<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					@elseif(session('error'))
						<div class="alert alert-danger alert-dismissible fade show">
							<i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					@endif

					{{-- Validation Errors --}}
					@if($errors->any())
						<div class="alert alert-danger alert-dismissible fade show">
							<h6><i class="bi bi-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
							<ul class="mb-0">
								@foreach($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
							<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						</div>
					@endif

					{{-- Reminder Form --}}
					<form action="{{ route('reminders.send.store') }}" method="POST" id="reminderForm">
						@csrf

						{{-- Category Selection (Optional) --}}
						<div class="mb-4">
							<label class="form-label fw-semibold">
								<i class="bi bi-tags me-2 text-success"></i>Select Category (Optional)
							</label>
							<select name="category_id" class="form-select form-select-lg">
								<option value="">-- All Categories / No Category Filter --</option>
								@foreach($categories as $category)
									<option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
										{{ $category->name }}
									</option>
								@endforeach
							</select>
							<small class="text-muted">Leave empty to send to all users matching other filters</small>
						</div>

						{{-- Filters Section --}}
						<div class="border-top pt-4 mb-4">
							<h6 class="fw-bold mb-3"><i class="bi bi-funnel me-2 text-primary"></i>User Filters (Optional)</h6>
							<p class="text-muted small mb-3">Target specific user groups</p>

							<div class="row">
								{{-- Gender Filter --}}
								<div class="col-md-4 mb-3">
									<label class="form-label fw-semibold">
										<i class="bi bi-gender-ambiguous me-2"></i>Gender
									</label>
									<select name="gender" class="form-select">
										<option value="">All Genders</option>
										<option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
										<option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
									</select>
								</div>

								{{-- Age Range Filter --}}
								<div class="col-md-4 mb-3">
									<label class="form-label fw-semibold">
										<i class="bi bi-calendar me-2"></i>Min Age
									</label>
									<input type="number" name="min_age" class="form-control"
										placeholder="e.g. 18" min="0" max="200" value="{{ old('min_age') }}">
								</div>

								<div class="col-md-4 mb-3">
									<label class="form-label fw-semibold">
										<i class="bi bi-calendar me-2"></i>Max Age
									</label>
									<input type="number" name="max_age" class="form-control"
										placeholder="e.g. 65" min="0" max="200" value="{{ old('max_age') }}">
								</div>
							</div>

							<div class="row">
								{{-- Zila Filter --}}
								<div class="col-md-6 mb-3">
									<label class="form-label fw-semibold">
										<i class="bi bi-geo-alt me-2"></i>District (Zila)
									</label>
									<select name="zila_id" id="zila_id" class="form-select">
										<option value="">All Districts</option>
										@foreach($zilas as $zila)
											<option value="{{ $zila->id }}" {{ old('zila_id') == $zila->id ? 'selected' : '' }}>
												{{ $zila->name }}
											</option>
										@endforeach
									</select>
								</div>

								{{-- Upazila Filter --}}
								<div class="col-md-6 mb-3">
									<label class="form-label fw-semibold">
										<i class="bi bi-geo-alt-fill me-2"></i>Upazila
									</label>
									<select name="upazila_id" id="upazila_id" class="form-select">
										<option value="">All Upazilas</option>
									</select>
								</div>
							</div>
						</div>

						{{-- Message Section --}}
						<div class="border-top pt-4 mb-4">
							<h6 class="fw-bold mb-3"><i class="bi bi-chat-text me-2 text-primary"></i>Notification Content</h6>

							{{-- Title --}}
							<div class="mb-4">
								<label class="form-label fw-semibold">
									<i class="bi bi-card-heading me-2"></i>Title *
								</label>
								<input type="text" name="title" class="form-control" placeholder="Enter reminder title" required value="{{ old('title') }}">
							</div>

							{{-- Message --}}
							<div class="mb-4">
								<label class="form-label fw-semibold">
									<i class="bi bi-chat-dots me-2"></i>Message *
								</label>
								<textarea name="message" class="form-control" rows="4" placeholder="Enter reminder message" required>{{ old('message') }}</textarea>
								<small class="text-muted">Maximum 500 characters</small>
							</div>
						</div>

						{{-- Submit Button --}}
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-success btn-lg">
								<i class="bi bi-send-fill me-2"></i>Send Reminder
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

	function filterUpazilas(zilaId) {
		const upazilaSelect = document.getElementById('upazila_id');
		upazilaSelect.innerHTML = '<option value="">All Upazilas</option>';

		allUpazilas.forEach(function(upazila) {
			if (upazila.zila_id == zilaId) {
				const option = document.createElement('option');
				option.value = upazila.id;
				option.textContent = upazila.name;
				upazilaSelect.appendChild(option);
			}
		});
	}

	document.getElementById('zila_id').addEventListener('change', function() {
		filterUpazilas(this.value);
	});

	document.getElementById('reminderForm').addEventListener('submit', function(e) {
		const minAge = parseInt(document.querySelector('[name="min_age"]').value);
		const maxAge = parseInt(document.querySelector('[name="max_age"]').value);

		if (minAge && maxAge && minAge > maxAge) {
			e.preventDefault();
			alert('Minimum age cannot be greater than maximum age');
			return false;
		}
	});
</script>
@endpush
@endsection

