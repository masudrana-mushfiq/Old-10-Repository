@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Add Donar</h1>
        <a href="{{ route('donar.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to list
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('donar.store') }}">
                @csrf
                @include('donar::partials.form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Donar
                    </button>
                    <a href="{{ route('donar.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const zilaSelect = document.getElementById('zila_id');
    const upazilaSelect = document.getElementById('upazila_id');

    async function loadUpazilas(zilaId, selectedId = null) {
        upazilaSelect.innerHTML = '<option value="">Loading...</option>';
        try {
            const res = await fetch(`{{ route('locations.api.zila-upazilas', ['zila_id' => 'ZILA_ID']) }}`.replace('ZILA_ID', zilaId));
            const data = await res.json();
            const items = data.data || [];
            let options = '<option value="">Select Upazila</option>';
            for (const item of items) {
                const sel = String(selectedId) === String(item.id) ? 'selected' : '';
                options += `<option value="${item.id}" ${sel}>${item.name}</option>`;
            }
            upazilaSelect.innerHTML = options;
        } catch (e) {
            upazilaSelect.innerHTML = '<option value="">Failed to load</option>';
        }
    }

    zilaSelect?.addEventListener('change', function () {
        const zilaId = this.value;
        upazilaSelect.innerHTML = '<option value="">Select Upazila</option>';
        if (zilaId) {
            loadUpazilas(zilaId);
        }
    });
});
</script>
@endpush


