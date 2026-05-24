@extends('layouts.app')
@section('title', 'Edit Appointment')
@section('page-title', 'Edit Appointment')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="form-card" style="max-width:700px;">
    <form method="POST" action="{{ route('appointments.update', $appointment) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Client / Student <span class="text-danger">*</span></label>
                <select name="client_id" class="form-select" required>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id', $appointment->client_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->student_id }} — {{ $c->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" name="appointment_date" class="form-control"
                       value="{{ old('appointment_date', $appointment->appointment_date->toDateString()) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Time <span class="text-danger">*</span></label>
                <input type="time" name="appointment_time" class="form-control"
                       value="{{ old('appointment_time', substr($appointment->appointment_time, 0, 5)) }}" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Purpose <span class="text-danger">*</span></label>
                <input type="text" name="purpose" class="form-control"
                       value="{{ old('purpose', $appointment->purpose) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    @foreach(['pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $appointment->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $appointment->notes) }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i>Update
                </button>
                <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
