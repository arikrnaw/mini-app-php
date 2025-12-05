@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Employee Details</h4>
                <div>
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>ID:</strong> {{ $employee->id }}
                </div>
                <div class="mb-3">
                    <strong>Nama:</strong> {{ $employee->nama }}
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> {{ $employee->email }}
                </div>
                <div class="mb-3">
                    <strong>Company:</strong> {{ $employee->company->nama }}
                </div>
                <div class="mb-3">
                    <strong>Created At:</strong> {{ $employee->created_at->format('d M Y H:i') }}
                </div>
                <div class="mb-3">
                    <strong>Updated At:</strong> {{ $employee->updated_at->format('d M Y H:i') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

