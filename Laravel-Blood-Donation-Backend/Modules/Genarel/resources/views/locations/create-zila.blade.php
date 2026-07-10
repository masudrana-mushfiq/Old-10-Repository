@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Add New District (Zila)</h2>
					<p class="text-muted mb-0">Create a new district entry</p>
				</div>
				<a href="{{ route('locations.zilas') }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Zilas
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8 col-xl-6 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-success text-white">
					<h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Create New District</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('locations.store-zila') }}" method="POST">
						@csrf

						<!-- English Name -->
						<div class="mb-4">
							<label class="form-label fw-semibold">
								<i class="bi bi-translate me-2"></i>District Name (English) *
							</label>
							<input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
								placeholder="e.g., Dhaka" required value="{{ old('name') }}">
							@error('name')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Bengali Name -->
						<div class="mb-4">
							<label class="form-label fw-semibold">
								<i class="bi bi-translate me-2"></i>District Name (Bengali) *
							</label>
							<input type="text" name="bn_name" class="form-control form-control-lg @error('bn_name') is-invalid @enderror"
								placeholder="e.g., ঢাকা" required value="{{ old('bn_name') }}">
							@error('bn_name')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-success btn-lg">
								<i class="bi bi-check-circle me-2"></i>Create District
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

