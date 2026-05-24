@extends('layouts.app')
@section('title', 'Edit Record')
@section('page-title', 'Edit Counseling Record')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('records.index') }}">Records</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('records.update', $record) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Client <span class="text-danger">*</span></label>
                <select name="client_id" class="form-select" required>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" {{ old('client_id', $record->client_id) == $c->id ? 'selected' : '' }}>
                            {{ $c->student_id }} — {{ $c->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Related Appointment</label>
                <select name="appointment_id" class="form-select">
                    <option value="">— None —</option>
                    @foreach($appointments as $appt)
                        <option value="{{ $appt->id }}" {{ old('appointment_id', $record->appointment_id) == $appt->id ? 'selected' : '' }}>
                            {{ $appt->appointment_date->format('M d, Y') }} — {{ $appt->client->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Session Date <span class="text-danger">*</span></label>
                <input type="date" name="session_date" class="form-control"
                       value="{{ old('session_date', $record->session_date->toDateString()) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Session #</label>
                <input type="number" name="session_number" class="form-control"
                       value="{{ old('session_number', $record->session_number) }}" min="1" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Concern Type <span class="text-danger">*</span></label>
                <select name="concern_type" class="form-select" required>
                    @foreach(['Academic','Personal','Family','Career','Mental Health','Behavioral','Financial','Social','Substance-related','Other'] as $ct)
                        <option value="{{ $ct }}" {{ old('concern_type', $record->concern_type) === $ct ? 'selected' : '' }}>{{ $ct }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Presenting Problem <span class="text-danger">*</span></label>
                <textarea name="presenting_problem" class="form-control" rows="4" required>{{ old('presenting_problem', $record->presenting_problem) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Intervention <span class="text-danger">*</span></label>
                <textarea name="intervention" class="form-control" rows="4" required>{{ old('intervention', $record->intervention) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Recommendations</label>
                <textarea name="recommendations" class="form-control" rows="3">{{ old('recommendations', $record->recommendations) }}</textarea>
            </div>

            <div class="col-md-4">
                <label class="form-label">Next Session</label>
                <input type="date" name="next_session" class="form-control"
                       value="{{ old('next_session', $record->next_session?->toDateString()) }}">
            </div>
            <div class="col-md-5">
                <label class="form-label">Counselor Name <span class="text-danger">*</span></label>
                <input type="text" name="counselor_name" class="form-control"
                       value="{{ old('counselor_name', $record->counselor_name) }}" required>
            </div>
            <div class="col-md-3 d-flex align-items-end pb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_confidential" id="isConf" value="1"
                           {{ old('is_confidential', $record->is_confidential) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="isConf">
                        <i class="fa-solid fa-lock me-1 text-danger"></i>Confidential
                    </label>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i>Update Record
                </button>
                <a href="{{ route('records.show', $record) }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
