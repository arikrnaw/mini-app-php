@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Company Details</h4>
                <div>
                    <a href="{{ route('companies.export-employees-pdf', $company->id) }}" class="btn btn-success">Export Employees PDF</a>
                    <a href="{{ route('companies.edit', $company->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('companies.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>ID:</strong> {{ $company->id }}
                </div>
                <div class="mb-3">
                    <strong>Logo:</strong><br>
                    @if($company->logo)
                        <img src="{{ route('company.logo', basename($company->logo)) }}" alt="Logo" style="max-width: 200px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                        <span class="text-muted" style="display:none;">No logo</span>
                    @else
                        <span class="text-muted">No logo</span>
                    @endif
                </div>
                <div class="mb-3">
                    <strong>Nama:</strong> {{ $company->nama }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> {{ $company->email }}
                </div>
                <div class="mb-3">
                    <strong>Website:</strong> <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                </div>
                <div class="mb-3">
                    <strong>Created At:</strong> {{ $company->created_at->format('d M Y H:i') }}
                </div>
                <div class="mb-3">
                    <strong>Updated At:</strong> {{ $company->updated_at->format('d M Y H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

