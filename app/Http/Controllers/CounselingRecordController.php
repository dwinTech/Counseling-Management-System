<?php

namespace App\Http\Controllers;

use App\Models\CounselingRecord;
use App\Models\Client;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounselingRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = CounselingRecord::with('client');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('client', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            })->orWhere('concern_type', 'like', "%{$search}%");
        }

        $records = $query->latest()->paginate(10)->withQueryString();
        return view('records.index', compact('records'));
    }

    public function create(Request $request)
    {
        $clients      = Client::orderBy('last_name')->get();
        $appointments = Appointment::with('client')
            ->where('status', 'confirmed')
            ->orWhere('status', 'pending')
            ->orderBy('appointment_date', 'desc')
            ->get();
        $selectedClient = $request->filled('client_id') ? Client::find($request->client_id) : null;
        return view('records.create', compact('clients', 'appointments', 'selectedClient'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id'       => 'required|exists:clients,id',
            'appointment_id'  => 'nullable|exists:appointments,id',
            'session_date'    => 'required|date',
            'session_number'  => 'required|integer|min:1',
            'concern_type'    => 'required|max:100',
            'presenting_problem' => 'required',
            'intervention'    => 'required',
            'recommendations' => 'nullable',
            'next_session'    => 'nullable|date',
            'counselor_name'  => 'required|max:150',
            'is_confidential' => 'boolean',
        ]);

        $data['is_confidential'] = $request->boolean('is_confidential');

        // Mark related appointment as completed
        if (!empty($data['appointment_id'])) {
            Appointment::where('id', $data['appointment_id'])->update(['status' => 'completed']);
        }

        CounselingRecord::create($data);
        return redirect()->route('records.index')->with('success', 'Counseling record saved successfully.');
    }

    public function show(CounselingRecord $record)
    {
        return view('records.show', compact('record'));
    }

    public function edit(CounselingRecord $record)
    {
        $clients      = Client::orderBy('last_name')->get();
        $appointments = Appointment::with('client')
            ->orderBy('appointment_date', 'desc')
            ->get();
        return view('records.edit', compact('record', 'clients', 'appointments'));
    }

    public function update(Request $request, CounselingRecord $record)
    {
        $data = $request->validate([
            'client_id'          => 'required|exists:clients,id',
            'appointment_id'     => 'nullable|exists:appointments,id',
            'session_date'       => 'required|date',
            'session_number'     => 'required|integer|min:1',
            'concern_type'       => 'required|max:100',
            'presenting_problem' => 'required',
            'intervention'       => 'required',
            'recommendations'    => 'nullable',
            'next_session'       => 'nullable|date',
            'counselor_name'     => 'required|max:150',
            'is_confidential'    => 'boolean',
        ]);

        $data['is_confidential'] = $request->boolean('is_confidential');
        $record->update($data);
        return redirect()->route('records.index')->with('success', 'Counseling record updated successfully.');
    }

    public function destroy(CounselingRecord $record)
    {
        $record->delete();
        return redirect()->route('records.index')->with('success', 'Record deleted successfully.');
    }

    public function print(CounselingRecord $record)
    {
        return view('records.print', compact('record'));
    }
}
