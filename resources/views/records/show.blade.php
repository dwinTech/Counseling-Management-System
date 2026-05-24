@extends('layouts.app')
@section('title', 'Record Details')
@section('page-title', 'Counseling Record')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item"><a href="{{ route('records.index') }}">Records</a></li>
            <li class="breadcrumb-item active">Details</li>
        </ol>
    </nav>
    <div class="d-flex gap-2">
        <a href="{{ route('records.print', $record) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
            <i class="fa-solid fa-print me-1"></i>Print
        </a>
        <a href="{{ route('records.edit', $record) }}" class="btn btn-sm btn-outline-warning">
            <i class="fa-solid fa-pen me-1"></i>Edit
        </a>
    </div>
</div>

<div class="form-card" style="max-width:760px;">
    {{-- Header --}}
    <div class="d-flex align-items-start gap-3 mb-4 pb-3 border-bottom">
        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
             style="width:56px;height:56px;background:linear-gradient(135deg,#2d6a4f,#52b788);color:#fff;font-size:1.3rem;font-weight:700;">
            {{ strtoupper(substr($record->client->first_name, 0, 1)) }}
        </div>
        <div class="flex-grow-1">
            <h5 class="fw-bold mb-0">{{ $record->client->full_name }}</h5>
            <div class="text-muted small">{{ $record->client->student_id }} &bull; {{ $record->client->course }} &bull; {{ $record->client->year_level }}</div>
        </div>
        <div class="text-end">
            <div class="badge bg-secondary mb-1">Session {{ $record->session_number }}</div><br>
            @if($record->is_confidential)
                <span class="badge badge-cancelled"><i class="fa-solid fa-lock me-1"></i>Confidential</span>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-sm-4">
            <div class="small text-muted mb-1">Session Date</div>
            <div class="fw-semibold">{{ $record->session_date->format('F d, Y') }}</div>
        </div>
        <div class="col-sm-4">
            <div class="small text-muted mb-1">Concern Type</div>
            <span class="badge bg-light text-dark border">{{ $record->concern_type }}</span>
        </div>
        <div class="col-sm-4">
            <div class="small text-muted mb-1">Next Session</div>
            <div class="fw-semibold">{{ $record->next_session?->format('F d, Y') ?? 'Not scheduled' }}</div>
        </div>
    </div>

    <div class="mb-3">
        <div class="small text-muted fw-semibold text-uppercase mb-1" style="letter-spacing:.5px;">Presenting Problem</div>
        <div class="p-3 rounded" style="background:#f8f9fa;line-height:1.7;">{{ $record->presenting_problem }}</div>
    </div>
    <div class="mb-3">
        <div class="small text-muted fw-semibold text-uppercase mb-1" style="letter-spacing:.5px;">Intervention / Treatment</div>
        <div class="p-3 rounded" style="background:#f8f9fa;line-height:1.7;">{{ $record->intervention }}</div>
    </div>
    @if($record->recommendations)
    <div class="mb-3">
        <div class="small text-muted fw-semibold text-uppercase mb-1" style="letter-spacing:.5px;">Recommendations</div>
        <div class="p-3 rounded" style="background:#f8f9fa;line-height:1.7;">{{ $record->recommendations }}</div>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
        <div>
            <div class="small text-muted">Counselor</div>
            <div class="fw-semibold">{{ $record->counselor_name }}</div>
        </div>
        <div class="text-end">
            <div class="small text-muted">Recorded</div>
            <div class="small">{{ $record->created_at->format('M d, Y h:i A') }}</div>
        </div>
    </div>
</div>
@endsection
