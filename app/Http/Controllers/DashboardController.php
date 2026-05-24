<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Appointment;
use App\Models\CounselingRecord;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients      = Client::count();
        $totalAppointments = Appointment::count();
        $totalRecords      = CounselingRecord::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();

        $todayAppointments = Appointment::with('client')
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_time')
            ->get();

        $upcomingAppointments = Appointment::with('client')
            ->whereDate('appointment_date', '>', Carbon::today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(5)
            ->get();

        $recentRecords = CounselingRecord::with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalClients',
            'totalAppointments',
            'totalRecords',
            'pendingAppointments',
            'todayAppointments',
            'upcomingAppointments',
            'recentRecords'
        ));
    }
}
