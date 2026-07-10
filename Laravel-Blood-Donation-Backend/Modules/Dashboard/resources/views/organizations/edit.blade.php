@extends('dashboard::components.layouts.dashboard')

@section('title', 'Edit Organization')

@section('content')
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-left">
            <h2>Edit Organization</h2>
            <p>Update organization details</p>
        </div>
        <a href="{{ route('organizations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <!-- Edit Form -->
    <div class="content-card">
        <div class="content-card-header">
            <h4><i class="bi bi-building"></i>Organization Details</h4>
        </div>
        <div class="p-4">
            <form action="{{ route('organizations.update', $organization) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Organization Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $organization->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="img" class="form-label">Organization Image</label>
                        @if($organization->img)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $organization->img) }}" alt="{{ $organization->name }}"
                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('img') is-invalid @enderror"
                            id="img" name="img" accept="image/*">
                        @error('img')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="zila_id" class="form-label">Zila <span class="text-danger">*</span></label>
                        <select class="form-select @error('zila_id') is-invalid @enderror"
                            id="zila_id" name="zila_id" required>
                            <option value="">Select Zila</option>
                            @foreach($zilas as $zila)
                                <option value="{{ $zila->id }}" {{ old('zila_id', $organization->zila_id) == $zila->id ? 'selected' : '' }}>
                                    {{ $zila->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('zila_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="upazila_id" class="form-label">Upazila <span class="text-danger">*</span></label>
                        <select class="form-select @error('upazila_id') is-invalid @enderror"
                            id="upazila_id" name="upazila_id" required>
                            <option value="">Select Upazila</option>
                            @foreach($upazilas as $upazila)
                                <option value="{{ $upazila->id }}" {{ old('upazila_id', $organization->upazila_id) == $upazila->id ? 'selected' : '' }}>
                                    {{ $upazila->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('upazila_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="details" class="form-label">Details</label>
                        <textarea class="form-control @error('details') is-invalid @enderror"
                            id="details" name="details" rows="4">{{ old('details', $organization->details) }}</textarea>
                        @error('details')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Update Organization
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const zilaSelect = document.getElementById('zila_id');
    const upazilaSelect = document.getElementById('upazila_id');

    if (zilaSelect) {
        zilaSelect.addEventListener('change', function() {
            const zilaId = this.value;

            upazilaSelect.innerHTML = '<option value="">Loading...</option>';

            if (zilaId) {
                fetch('/organizations/get-upazilas?zila_id=' + zilaId, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                })
                .then(response => response.json())
                .then(data => {
                    upazilaSelect.innerHTML = '<option value="">Select Upazila</option>';
                    data.forEach(upazila => {
                        const option = document.createElement('option');
                        option.value = upazila.id;
                        option.textContent = upazila.name;
                        upazilaSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    upazilaSelect.innerHTML = '<option value="">Error loading upazilas</option>';
                });
            } else {
                upazilaSelect.innerHTML = '<option value="">Select Upazila</option>';
            }
        });
    }
});
</script>
@endpush
