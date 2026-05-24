@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    {{-- Stat Cards --}}
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e8f5e9,#c8e6c9);">
            <div class="icon" style="background:#2d6a4f;color:#fff;"><i class="fa-solid fa-users"></i></div>
            <div class="number" style="color:#1b4332;">{{ $totalClients }}</div>
            <div class="label" style="color:#2d6a4f;">Total Clients</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e3f2fd,#bbdefb);">
            <div class="icon" style="background:#1565c0;color:#fff;"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="number" style="color:#0d47a1;">{{ $totalAppointments }}</div>
            <div class="label" style="color:#1565c0;">Total Appointments</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#fff3e0,#ffe0b2);">
            <div class="icon" style="background:#e65100;color:#fff;"><i class="fa-solid fa-file-medical"></i></div>
            <div class="number" style="color:#bf360c;">{{ $totalRecords }}</div>
            <div class="label" style="color:#e65100;">Counseling Records</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#fce4ec,#f8bbd0);">
            <div class="icon" style="background:#ad1457;color:#fff;"><i class="fa-solid fa-hourglass-half"></i></div>
            <div class="number" style="color:#880e4f;">{{ $pendingAppointments }}</div>
            <div class="label" style="color:#ad1457;">Pending Appointments</div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Today's Appointments --}}
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-calendar-day me-2 text-success"></i>Today's Appointments</h6>
                <span class="badge bg-success">{{ $todayAppointments->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Time</th><th>Client</th><th>Purpose</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($todayAppointments as $appt)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $appt->client->full_name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $appt->client->student_id }}</div>
                            </td>
                            <td class="small">{{ $appt->purpose }}</td>
                            <td>
                                <span class="badge badge-{{ $appt->status }}">{{ ucfirst($appt->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3"><i class="fa-solid fa-calendar-xmark me-1"></i>No appointments today</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Upcoming Appointments --}}
    <div class="col-lg-6">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-clock me-2 text-primary"></i>Upcoming Appointments</h6>
                <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Client</th><th>Purpose</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($upcomingAppointments as $appt)
                        <tr>
                            <td class="small">{{ $appt->appointment_date->format('M d, Y') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $appt->client->full_name }}</div>
                            </td>
                            <td class="small">{{ $appt->purpose }}</td>
                            <td>
                                <span class="badge badge-{{ $appt->status }}">{{ ucfirst($appt->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No upcoming appointments</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Counseling Records --}}
    <div class="col-12">
        <div class="table-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="fa-solid fa-file-lines me-2 text-warning"></i>Recent Counseling Records</h6>
                <a href="{{ route('records.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Date</th><th>Client</th><th>Concern Type</th><th>Counselor</th><th>Confidential</th></tr></thead>
                    <tbody>
                    @forelse($recentRecords as $rec)
                        <tr>
                            <td class="small">{{ $rec->session_date->format('M d, Y') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $rec->client->full_name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ $rec->client->student_id }}</div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $rec->concern_type }}</span></td>
                            <td class="small">{{ $rec->counselor_name }}</td>
                            <td>
                                @if($rec->is_confidential)
                                    <span class="badge badge-cancelled"><i class="fa-solid fa-lock me-1"></i>Yes</span>
                                @else
                                    <span class="badge bg-light text-muted border">No</span>
                                @endif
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
