@extends('layouts.app')
@section('title', 'Edit Client')
@section('page-title', 'Edit Client')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
            <li class="breadcrumb-item"><a href="{{ route('clients.show', $client) }}">{{ $client->full_name }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('clients.update', $client) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Student ID <span class="text-danger">*</span></label>
                <input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror"
                       value="{{ old('student_id', $client->student_id) }}" required>
                @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                       value="{{ old('first_name', $client->first_name) }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                       value="{{ old('last_name', $client->last_name) }}" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                    @foreach(['Male','Female','Other'] as $g)
                        <option value="{{ $g }}" {{ old('gender', $client->gender) === $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Birthdate</label>
                <input type="date" name="birthdate" class="form-control"
                       value="{{ old('birthdate', $client->birthdate?->toDateString()) }}">
            </div>

            <div class="col-md-5">
                <label class="form-label">Course / Program</label>
                <input type="text" name="course" class="form-control" value="{{ old('course', $client->course) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Year Level</label>
                <select name="year_level" class="form-select">
                    <option value="">Select</option>
                    @foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year','Graduate'] as $y)
                        <option value="{{ $y }}" {{ old('year_level', $client->year_level) === $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $client->address) }}">
            </div>

            <div class="col-12">
                <label class="form-label">Notes / Remarks</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $client->notes) }}</textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i>Update Client
                </button>
                <a href="{{ route('clients.show', $client) }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
