<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Counseling Record — {{ $record->client->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; padding: 30px; }
        .header { border-bottom: 3px solid #2d6a4f; padding-bottom: 12px; margin-bottom: 20px; }
        .header h2 { color: #2d6a4f; font-size: 18px; }
        .header p { font-size: 11px; color: #555; }
        .badge-conf { background: #f8d7da; color: #842029; padding: 2px 8px; border-radius: 4px; font-size: 11px; }
        .section-title { background: #2d6a4f; color: #fff; padding: 4px 10px; font-weight: bold; font-size: 11px; letter-spacing: 1px; margin: 14px 0 8px; }
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
        .info-item label { font-size: 10px; color: #888; text-transform: uppercase; }
        .info-item p { font-weight: bold; }
        .content-block { background: #f9f9f9; border-left: 3px solid #2d6a4f; padding: 10px; margin-bottom: 10px; line-height: 1.7; }
        .footer { margin-top: 30px; border-top: 2px solid #2d6a4f; padding-top: 12px; display: flex; justify-content: space-between; }
        .sig-line { border-bottom: 1px solid #111; width: 200px; margin-bottom: 4px; }
        @media print { body { padding: 15px; } }
    </style>
</head>
<body onload="window.print()">

<div class="header">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
        <div>
            <h2>&#10084; Counseling Management System</h2>
            <p>Confidential Counseling Record &mdash; For Authorized Use Only</p>
        </div>
        <div style="text-align:right;">
            @if($record->is_confidential)
                <span class="badge-conf">&#128274; CONFIDENTIAL</span>
            @endif
            <p style="font-size:10px;margin-top:4px;">Record #{{ str_pad($record->id, 5, '0', STR_PAD_LEFT) }}</p>
            <p style="font-size:10px;">Printed: {{ now()->format('M d, Y h:i A') }}</p>
        </div>
    </div>
</div>

<div class="section-title">CLIENT INFORMATION</div>
<div class="info-grid">
    <div class="info-item"><label>Full Name</label><p>{{ $record->client->full_name }}</p></div>
    <div class="info-item"><label>Student ID</label><p>{{ $record->client->student_id }}</p></div>
    <div class="info-item"><label>Gender</label><p>{{ $record->client->gender }}</p></div>
    <div class="info-item"><label>Course</label><p>{{ $record->client->course ?? '—' }}</p></div>
    <div class="info-item"><label>Year Level</label><p>{{ $record->client->year_level ?? '—' }}</p></div>
    <div class="info-item"><label>Contact</label><p>{{ $record->client->phone ?? $record->client->email ?? '—' }}</p></div>
</div>

<div class="section-title">SESSION INFORMATION</div>
<div class="info-grid">
    <div class="info-item"><label>Session Date</label><p>{{ $record->session_date->format('F d, Y') }}</p></div>
    <div class="info-item"><label>Session Number</label><p>Session {{ $record->session_number }}</p></div>
    <div class="info-item"><label>Concern Type</label><p>{{ $record->concern_type }}</p></div>
    <div class="info-item"><label>Next Session</label><p>{{ $record->next_session?->format('F d, Y') ?? 'Not Scheduled' }}</p></div>
    <div class="info-item"><label>Counselor</label><p>{{ $record->counselor_name }}</p></div>
</div>

<div class="section-title">PRESENTING PROBLEM</div>
<div class="content-block">{{ $record->presenting_problem }}</div>

<div class="section-title">INTERVENTION / TREATMENT</div>
<div class="content-block">{{ $record->intervention }}</div>

@if($record->recommendations)
<div class="section-title">RECOMMENDATIONS</div>
<div class="content-block">{{ $record->recommendations }}</div>
@endif

<div class="footer">
    <div>
        <div class="sig-line"></div>
        <p style="font-size:11px;">{{ $record->counselor_name }}</p>
        <p style="font-size:10px;color:#888;">Counselor's Signature over Printed Name</p>
    </div>
    <div style="text-align:right;">
        <p style="font-size:10px;color:#888;">This document is strictly confidential.</p>
        <p style="font-size:10px;color:#888;">Unauthorized disclosure is prohibited.</p>
    </div>
</div>

</body>
</html>
