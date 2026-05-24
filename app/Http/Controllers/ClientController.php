<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $clients = $query->latest()->paginate(10)->withQueryString();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'   => 'required|unique:clients,student_id|max:50',
            'first_name'   => 'required|max:100',
            'last_name'    => 'required|max:100',
            'email'        => 'nullable|email|max:150',
            'phone'        => 'nullable|max:30',
            'gender'       => 'required|in:Male,Female,Other',
            'birthdate'    => 'nullable|date',
            'address'      => 'nullable|max:300',
            'course'       => 'nullable|max:100',
            'year_level'   => 'nullable|max:50',
            'notes'        => 'nullable',
        ]);

        Client::create($data);
        return redirect()->route('clients.index')->with('success', 'Client registered successfully.');
    }

    public function show(Client $client)
    {
        $appointments = $client->appointments()->latest()->get();
        $records      = $client->counselingRecords()->latest()->get();
        return view('clients.show', compact('client', 'appointments', 'records'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $data = $request->validate([
            'student_id'   => 'required|max:50|unique:clients,student_id,' . $client->id,
            'first_name'   => 'required|max:100',
            'last_name'    => 'required|max:100',
            'email'        => 'nullable|email|max:150',
            'phone'        => 'nullable|max:30',
            'gender'       => 'required|in:Male,Female,Other',
            'birthdate'    => 'nullable|date',
            'address'      => 'nullable|max:300',
            'course'       => 'nullable|max:100',
            'year_level'   => 'nullable|max:50',
            'notes'        => 'nullable',
        ]);

        $client->update($data);
        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
