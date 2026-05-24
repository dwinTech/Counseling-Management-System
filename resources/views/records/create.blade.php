@extends('layouts.app')
@section('title', 'Add Counseling Record')
@section('page-title', 'New Counseling Record')

@section('content')
<div class="mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('records.index') }}">Records</a></li>
            <li class="breadcrumb-item active">New Record</li>
        </ol>
    </nav>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('records.store') }}">
        @csrf
        <div class="row g-3">
            {{-- Client & Appointment --}}
            <div class="col-md-6">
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
                <label class="form-label">Related Appointment (optional)</label>
                <select name="appointment_id" class="form-select">
                    <option value="">— None —</option>
                    @foreach($appointments as $appt)
                        <option value="{{ $appt->id }}" {{ old('appointment_id') == $appt->id ? 'selected' : '' }}>
                            {{ $appt->appointment_date->format('M d, Y') }} — {{ $appt->client->full_name }} — {{ $appt->purpose }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Session Info --}}
            <div class="col-12"><div class="section-divider"><span class="text-muted small fw-semibold">SESSION INFORMATION</span></div></div>

            <div class="col-md-4">
                <label class="form-label">Session Date <span class="text-danger">*</span></label>
                <input type="date" name="session_date" class="form-control @error('session_date') is-invalid @enderror"
                       value="{{ old('session_date', now()->toDateString()) }}" required>
                @error('session_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Session # <span class="text-danger">*</span></label>
                <input type="number" name="session_number" class="form-control @error('session_number') is-invalid @enderror"
                       value="{{ old('session_number', 1) }}" min="1" required>
                @error('session_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label">Concern Type <span class="text-danger">*</span></label>
                <select name="concern_type" class="form-select @error('concern_type') is-invalid @enderror" required>
                    <option value="">— Select —</option>
                    @foreach(['Academic','Personal','Family','Career','Mental Health','Behavioral','Financial','Social','Substance-related','Other'] as $ct)
                        <option value="{{ $ct }}" {{ old('concern_type') === $ct ? 'selected' : '' }}>{{ $ct }}</option>
                    @endforeach
                </select>
                @error('concern_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Record Content --}}
            <div class="col-12"><div class="section-divider"><span class="text-muted small fw-semibold">RECORD CONTENT</span></div></div>

            <div class="col-12">
                <label class="form-label">Presenting Problem <span class="text-danger">*</span></label>
                <textarea name="presenting_problem" class="form-control @error('presenting_problem') is-invalid @enderror"
                          rows="4" placeholder="Describe the client's presenting problem or concern..." required>{{ old('presenting_problem') }}</textarea>
                @error('presenting_problem')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Intervention / Treatment <span class="text-danger">*</span></label>
                <textarea name="intervention" class="form-control @error('intervention') is-invalid @enderror"
                          rows="4" placeholder="Describe interventions, techniques used..." required>{{ old('intervention') }}</textarea>
                @error('intervention')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Recommendations</label>
                <textarea name="recommendations" class="form-control" rows="3" placeholder="Follow-up actions, referrals, homework...">{{ old('recommendations') }}</textarea>
            </div>

            {{-- Follow-up & Counselor --}}
            <div class="col-12"><div class="section-divider"><span class="text-muted small fw-semibold">FOLLOW-UP & SIGN-OFF</span></div></div>

            <div class="col-md-4">
                <label class="form-label">Next Session Date</label>
                <input type="date" name="next_session" class="form-control" value="{{ old('next_session') }}">
            </div>
            <div class="col-md-5">
                <label class="form-label">Counselor Name <span class="text-danger">*</span></label>
                <input type="text" name="counselor_name" class="form-control @error('counselor_name') is-invalid @enderror"
                       value="{{ old('counselor_name', auth()->user()->name) }}" required>
                @error('counselor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3 d-flex align-items-end pb-2">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_confidential" id="isConf" value="1"
                           {{ old('is_confidential', true) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="isConf">
                        <i class="fa-solid fa-lock me-1 text-danger"></i>Confidential
                    </label>
                </div>
            </div>

            <div class="col-12 d-flex gap-2 pt-1">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-save me-1"></i>Save Record
                </button>
                <a href="{{ route('records.index') }}" class="btn btn-outline-secondary px-4">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
