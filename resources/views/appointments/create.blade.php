@extends('layouts.app')
@section('title', 'Schedule Appointment')
@section('page-title', 'Schedule Appointment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item active">Schedule New</li>
        </ol>
    </nav>
</div>

<div class="form-card" style="max-width:700px;">
    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Client / Student <span class="text-danger">*</span></label>
                <select name="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                    <option value="">— Select Client —</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id', request('client_id')) == $c->id ? 'selected' : '' }}>
                            {{ $c->student_id }} — {{ $c->full_name }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Appointment Date <span class="text-danger">*</span></label>
                <input type="date" name="appointment_date" class="form-control @error('appointment_date') is-invalid @enderror"
                       value="{{ old('appointment_date') }}" required>
                @error('appointment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Appointment Time <span class="text-danger">*</span></label>
                <input type="time" name="appointment_time" class="form-control @error('appointment_time') is-invalid @enderror"
                       value="{{ old('appointment_time', '09:00') }}" required>
                @error('appointment_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Purpose / Concern <span class="text-danger">*</span></label>
                <input type="text" name="purpose" class="form-control @error('purpose') is-invalid @enderror"
                       value="{{ old('purpose') }}" placeholder="e.g. Academic Stress, Career Guidance..." required>
                @error('purpose')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    @foreach(['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', 'pending') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3" placeholder="Additional notes...">{{ old('notes') }}</textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-calendar-plus me-1"></i>Schedule
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
