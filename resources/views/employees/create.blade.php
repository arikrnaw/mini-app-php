@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Create New Employee</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                               id="nama" name="nama" value="{{ old('nama') }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>
                        <select class="form-control @error('company_id') is-invalid @enderror" 
                                id="company_id" name="company_id" required>
                            @if(old('company_id'))
                                @php
                                    $selectedCompany = \App\Models\Company::find(old('company_id'));
                                @endphp
                                @if($selectedCompany)
                                    <option value="{{ $selectedCompany->id }}" selected>{{ $selectedCompany->nama }}</option>
                                @endif
                            @endif
                        </select>
                        @error('company_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Employee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Select2 CSS dan JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi Select2 dengan AJAX untuk company dropdown
    // Menggunakan AJAX untuk load data dengan pagination
    $('#company_id').select2({
        placeholder: 'Select Company',
        allowClear: true,
        ajax: {
            url: '{{ route("api.companies") }}',
            dataType: 'json',
            delay: 250, // Delay 250ms setelah user mengetik
            data: function (params) {
                return {
                    search: params.term, // Search term dari user
                    page: params.page || 1 // Page number untuk pagination
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;
                
                return {
                    results: data.results, // Data companies
                    pagination: {
                        more: data.pagination.more // Apakah masih ada data berikutnya
                    }
                };
            },
            cache: true
        },
        minimumInputLength: 0, // Bisa search tanpa harus mengetik
        width: '100%'
    });
    
    // Set nilai old input jika ada (untuk maintain data saat validasi error)
    @if(old('company_id'))
        var oldCompanyId = {{ old('company_id') }};
        var oldCompanyName = '{{ old('company_id') ? \App\Models\Company::find(old('company_id'))?->nama : '' }}';
        if (oldCompanyId && oldCompanyName) {
            var option = new Option(oldCompanyName, oldCompanyId, true, true);
            $('#company_id').append(option).trigger('change');
        }
    @endif
});
</script>
@endpush

