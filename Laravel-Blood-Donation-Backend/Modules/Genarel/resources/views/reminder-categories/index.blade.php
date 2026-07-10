@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Reminder Categories</h2>
					<p class="text-muted mb-0">Manage reminder categories</p>
				</div>
				<a href="{{ route('genarel.reminder-categories.create') }}" class="btn btn-primary">
					<i class="bi bi-plus-circle me-2"></i>Create New Category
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
		<div class="col-12">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-tags me-2"></i>All Reminder Categories</h5>
				</div>

				<div class="card-body p-4">
					@if($categories->count() > 0)
					<div class="table-responsive">
						<table class="table table-hover">
							<thead>
								<tr>
									<th>ID</th>
									<th>Category Name</th>
									<th>Description</th>
									<th>Subscribed Users</th>
									<th>Created At</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								@foreach($categories as $category)
								<tr>
									<td>{{ $category->id }}</td>
									<td>
										<strong>{{ $category->name }}</strong>
									</td>
									<td>
										<span class="text-muted">{{ $category->description ?? 'N/A' }}</span>
									</td>
									<td>
										<span class="badge bg-info">{{ $category->users_count }} users</span>
									</td>
									<td>{{ $category->created_at->format('M d, Y') }}</td>
									<td>
										<div class="btn-group" role="group">
											<a href="{{ route('genarel.reminder-categories.edit', $category->id) }}" class="btn btn-sm btn-warning" title="Edit">
												<i class="bi bi-pencil"></i>
											</a>
											<form action="{{ route('genarel.reminder-categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
												@csrf
												@method('DELETE')
												<button type="submit" class="btn btn-sm btn-danger" title="Delete">
													<i class="bi bi-trash"></i>
												</button>
											</form>
										</div>
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>

					<!-- Pagination -->
					<div class="mt-4">
						{{ $categories->links() }}
					</div>
					@else
					<div class="text-center py-5">
						<i class="bi bi-inbox fs-1 text-muted"></i>
						<p class="text-muted mt-3">No reminder categories found.</p>
						<a href="{{ route('genarel.reminder-categories.create') }}" class="btn btn-primary">
							<i class="bi bi-plus-circle me-2"></i>Create First Category
						</a>
					</div>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

