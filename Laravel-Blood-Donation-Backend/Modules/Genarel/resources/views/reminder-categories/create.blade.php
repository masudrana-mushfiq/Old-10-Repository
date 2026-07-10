@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Create Reminder Category</h2>
					<p class="text-muted mb-0">Add a new reminder category to organize reminders</p>
				</div>
				<a href="{{ route('genarel.reminder-categories.index') }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Categories
				</a>
			</div>
		</div>
	</div>

	<!-- Success Message -->
	@if(session('success'))
	<div class="alert alert-success alert-dismissible fade show" role="alert">
		<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
	@endif

	<div class="row">
		<div class="col-lg-8 col-xl-6 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Reminder Category Information</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('genarel.reminder-categories.store') }}" method="POST">
						@csrf

						<!-- Category Name -->
						<div class="mb-4">
							<label class="form-label fw-semibold">
								<i class="bi bi-tag me-2"></i>Category Name *
							</label>
							<input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
								placeholder="e.g., Blood Donation Reminder, Emergency Alert" required value="{{ old('name') }}">
							@error('name')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Description -->
						<div class="mb-4">
							<label class="form-label fw-semibold">
								<i class="bi bi-file-text me-2"></i>Description
							</label>
							<textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4"
								placeholder="Enter a brief description about this reminder category...">{{ old('description') }}</textarea>
							@error('description')
								<small class="text-danger">{{ $message }}</small>
							@enderror
							<small class="text-muted">Optional: Provide additional details about this category</small>
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-check-circle me-2"></i>Create Category
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

