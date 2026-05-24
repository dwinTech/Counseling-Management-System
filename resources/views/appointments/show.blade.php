@extends('layouts.app')
@section('title', 'Appointment Details')
@section('page-title', 'Appointment Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('appointments.index') }}">Appointments</a></li>
            <li class="breadcrumb-item active">Details</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <a href="{{ route('appointments.edit', $appointment) }}" class="btn btn-sm btn-outline-warning">
            <i class="fa-solid fa-pen me-1"></i>Edit
        </a>
        <a href="{{ route('records.create') }}?client_id={{ $appointment->client_id }}" class="btn btn-sm btn-outline-success">
            <i class="fa-solid fa-file-medical me-1"></i>Create Record
        </a>
    </div>
</div>

<div class="form-card" style="max-width:600px;">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="rounded-circle d-flex align-items-center justify-content-center"
             style="width:56px;height:56px;background:linear-gradient(135deg,#1565c0,#42a5f5);color:#fff;font-size:1.3rem;font-weight:700;">
            {{ strtoupper(substr($appointment->client->first_name, 0, 1)) }}
        </div>
        <div>
            <h5 class="fw-bold mb-0">{{ $appointment->client->full_name }}</h5>
            <div class="text-muted small">{{ $appointment->client->student_id }} &bull; {{ $appointment->client->course }}</div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6">
            <div class="p-3 rounded" style="background:#f8f9fa;">
                <div class="text-muted small mb-1">Date</div>
                <div class="fw-semibold">{{ $appointment->appointment_date->format('F d, Y') }}</div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="p-3 rounded" style="background:#f8f9fa;">
                <div class="text-muted small mb-1">Time</div>
                <div class="fw-semibold">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</div>
            </div>
        </div>
        <div class="col-sm-8">
            <div class="p-3 rounded" style="background:#f8f9fa;">
                <div class="text-muted small mb-1">Purpose</div>
                <div class="fw-semibold">{{ $appointment->purpose }}</div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="p-3 rounded" style="background:#f8f9fa;">
                <div class="text-muted small mb-1">Status</div>
                <span class="badge badge-{{ $appointment->status }} fs-6">{{ ucfirst($appointment->status) }}</span>
            </div>
        </div>
        @if($appointment->notes)
        <div class="col-12">
            <div class="p-3 rounded" style="background:#f8f9fa;">
                <div class="text-muted small mb-1">Notes</div>
                <div>{{ $appointment->notes }}</div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
