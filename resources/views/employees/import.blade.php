@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>Import Employees from Excel</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Format Excel:</strong>
                    <ul class="mb-0">
                        <li>Kolom A: nama (wajib)</li>
                        <li>Kolom B: email (wajib)</li>
                        <li>Kolom C: company_id (opsional, ID company)</li>
                        <li>Kolom D: company_nama (opsional, nama company untuk lookup)</li>
                    </ul>
                    <p class="mb-0 mt-2"><strong>Note:</strong> Minimum 100 records, akan di-import dengan chunking per 10 records.</p>
                </div>

                <form action="{{ route('employees.import.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="file" class="form-label">Excel File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".xlsx,.xls" required>
                        <small class="form-text text-muted">Format: .xlsx atau .xls, maksimal 5MB</small>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @error('error')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Import Employees</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

