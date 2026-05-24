@extends('layouts.app')
@section('title', 'Appointments')
@section('page-title', 'Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2 flex-wrap">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search client..."
               value="{{ request('search') }}" style="width:200px;">
        <select name="status" class="form-select form-select-sm" style="width:140px;">
            <option value="">All Status</option>
            @foreach(['pending','confirmed','completed','cancelled'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
        @if(request()->hasAny(['search','status']))
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-xmark"></i></a>
        @endif
    </form>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i>Schedule Appointment
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Time</th><th>Client</th><th>Purpose</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse($appointments as $appt)
                <tr>
                    <td class="small fw-semibold">{{ $appt->appointment_date->format('M d, Y') }}</td>
                    <td class="small">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('h:i A') }}</td>
                    <td>
                        <a href="{{ route('clients.show', $appt->client) }}" class="text-decoration-none fw-semibold small">
                            {{ $appt->client->full_name }}
                        </a>
                        <div class="text-muted" style="font-size:.75rem;">{{ $appt->client->student_id }}</div>
                    </td>
                    <td class="small">{{ $appt->purpose }}</td>
                    <td>
                        <span class="badge badge-{{ $appt->status }}">{{ ucfirst($appt->status) }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('appointments.show', $appt) }}" class="btn btn-sm btn-outline-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('appointments.destroy', $appt) }}" onsubmit="return confirm('Delete this appointment?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">
                    <i class="fa-solid fa-calendar-xmark fa-2x mb-2 d-block"></i>No appointments found
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
        <div class="px-3 py-2 border-top">{{ $appointments->links() }}</div>
    @endif
</div>
@endsection
