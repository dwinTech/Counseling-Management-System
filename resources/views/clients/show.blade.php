@extends('layouts.app')
@section('title', $client->full_name)
@section('page-title', 'Client Profile')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
            <li class="breadcrumb-item active">{{ $client->full_name }}</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-warning">
            <i class="fa-solid fa-pen me-1"></i>Edit
        </a>
        <a href="{{ route('appointments.create') }}?client_id={{ $client->id }}" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-calendar-plus me-1"></i>New Appointment
        </a>
        <a href="{{ route('records.create') }}?client_id={{ $client->id }}" class="btn btn-sm btn-outline-success">
            <i class="fa-solid fa-file-plus me-1"></i>New Record
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="form-card text-center">
            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                 style="width:80px;height:80px;background:linear-gradient(135deg,#2d6a4f,#52b788);font-size:2rem;color:#fff;font-weight:700;">
                {{ strtoupper(substr($client->first_name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-0">{{ $client->full_name }}</h5>
            <div class="text-muted small mb-3">{{ $client->student_id }}</div>

            <div class="text-start small">
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Gender</span><span class="fw-semibold">{{ $client->gender }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Birthdate</span>
                    <span class="fw-semibold">{{ $client->birthdate?->format('M d, Y') ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Email</span><span class="fw-semibold">{{ $client->email ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Phone</span><span class="fw-semibold">{{ $client->phone ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Course</span><span class="fw-semibold">{{ $client->course ?? '—' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="text-muted">Year Level</span><span class="fw-semibold">{{ $client->year_level ?? '—' }}</span>
                </div>
                <div class="py-2">
                    <span class="text-muted">Address</span>
                    <div class="fw-semibold">{{ $client->address ?? '—' }}</div>
                </div>
            </div>

            @if($client->notes)
            <div class="mt-3 p-2 rounded" style="background:#f8f9fa;text-align:left;">
                <div class="small text-muted mb-1">Notes</div>
                <div class="small">{{ $client->notes }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Appointments --}}
        <div class="table-card mb-3">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-calendar-check me-2 text-primary"></i>Appointments ({{ $appointments->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Time</th><th>Purpose</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($appointments as $appt)
                        <tr>
                            <td class="small">{{ $appt->appointment_date->format('M d, Y') }}</td>
                            <td class="small">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</td>
                            <td class="small">{{ $appt->purpose }}</td>
                            <td><span class="badge badge-{{ $appt->status }}">{{ ucfirst($appt->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No appointments yet</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Counseling Records --}}
        <div class="table-card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-file-medical me-2 text-success"></i>Counseling Records ({{ $records->count() }})</h6>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Session #</th><th>Concern</th><th>Counselor</th><th></th></tr></thead>
                    <tbody>
                    @forelse($records as $rec)
                        <tr>
                            <td class="small">{{ $rec->session_date->format('M d, Y') }}</td>
                            <td class="text-center"><span class="badge bg-secondary">{{ $rec->session_number }}</span></td>
                            <td class="small">{{ $rec->concern_type }}</td>
                            <td class="small">{{ $rec->counselor_name }}</td>
                            <td>
                                <a href="{{ route('records.show', $rec) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No records yet</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
