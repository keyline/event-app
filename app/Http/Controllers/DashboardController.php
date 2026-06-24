<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Event;
use App\Models\EventRegistration;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $eventQuery = Event::query();
        $registrationQuery = EventRegistration::query();

        if (!$user->isSuperAdmin()) {
            $eventQuery->where('company_id', $user->company_id);
            $registrationQuery->where('company_id', $user->company_id);
        }

        return view('dashboard.index', [
            'companies' => $user->isSuperAdmin() ? Company::count() : 1,
            'events' => $eventQuery->count(),
            'registrations' => $registrationQuery->count(),
            'checkedIn' => (clone $registrationQuery)->whereNotNull('checked_in_at')->count(),
            'recentRegistrations' => $registrationQuery->with('event.company')->latest()->limit(8)->get(),
        ]);
    }
}
