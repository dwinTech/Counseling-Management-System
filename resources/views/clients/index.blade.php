@extends('layouts.app')
@section('title', 'Clients')
@section('page-title', 'Clients / Students')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, ID, email..."
               value="{{ request('search') }}" style="width:240px;">
        <button class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-search"></i></button>
        @if(request('search'))
            <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-xmark"></i></a>
        @endif
    </form>
    <a href="{{ route('clients.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i>Add Client
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student ID</th><th>Full Name</th><th>Gender</th>
                    <th>Course</th><th>Year</th><th>Contact</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($clients as $client)
                <tr>
                    <td><span class="badge bg-light text-dark border fw-semibold">{{ $client->student_id }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $client->full_name }}</div>
                        <div class="text-muted small">{{ $client->email }}</div>
                    </td>
                    <td><span class="badge {{ $client->gender === 'Female' ? 'bg-pink text-white' : ($client->gender === 'Male' ? 'bg-primary' : 'bg-secondary') }}"
                            style="{{ $client->gender === 'Female' ? 'background:#e91e8c!important;' : '' }}">{{ $client->gender }}</span></td>
                    <td class="small">{{ $client->course ?? '—' }}</td>
                    <td class="small">{{ $client->year_level ?? '—' }}</td>
                    <td class="small">{{ $client->phone ?? '—' }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Delete this client?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">
                    <i class="fa-solid fa-users-slash fa-2x mb-2 d-block"></i>No clients found
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($clients->hasPages())
        <div class="px-3 py-2 border-top">{{ $clients->links() }}</div>
    @endif
</div>
@endsection
