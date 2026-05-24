@extends('layouts.app')
@section('title', 'Counseling Records')
@section('page-title', 'Counseling Records')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search client or concern..."
               value="{{ request('search') }}" style="width:240px;">
        <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
        @if(request('search'))
            <a href="{{ route('records.index') }}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-xmark"></i></a>
        @endif
    </form>
    <a href="{{ route('records.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i>Add Record
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Date</th><th>Client</th><th>Session #</th><th>Concern Type</th><th>Counselor</th><th>Confidential</th><th>Actions</th></tr>
            </thead>
            <tbody>
            @forelse($records as $rec)
                <tr>
                    <td class="small fw-semibold">{{ $rec->session_date->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('clients.show', $rec->client) }}" class="text-decoration-none fw-semibold small">
                            {{ $rec->client->full_name }}
                        </a>
                        <div class="text-muted" style="font-size:.75rem;">{{ $rec->client->student_id }}</div>
                    </td>
                    <td class="text-center"><span class="badge bg-secondary">Session {{ $rec->session_number }}</span></td>
                    <td><span class="badge bg-light text-dark border small">{{ $rec->concern_type }}</span></td>
                    <td class="small">{{ $rec->counselor_name }}</td>
                    <td>
                        @if($rec->is_confidential)
                            <span class="badge badge-cancelled"><i class="fa-solid fa-lock me-1"></i>Confidential</span>
                        @else
                            <span class="badge bg-light text-muted border">No</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('records.show', $rec) }}" class="btn btn-sm btn-outline-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('records.print', $rec) }}" class="btn btn-sm btn-outline-secondary" title="Print" target="_blank"><i class="fa-solid fa-print"></i></a>
                            <a href="{{ route('records.edit', $rec) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('records.destroy', $rec) }}" onsubmit="return confirm('Delete this record?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">
                    <i class="fa-solid fa-file-medical fa-2x mb-2 d-block"></i>No counseling records found
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
        <div class="px-3 py-2 border-top">{{ $records->links() }}</div>
    @endif
</div>
@endsection
