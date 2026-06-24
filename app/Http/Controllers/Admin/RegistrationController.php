<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = $this->query($request)->with('event.company')->latest()->paginate(20)->withQueryString();
        $events = $this->events();

        return view('registrations.index', compact('registrations', 'events'));
    }

    public function show(EventRegistration $registration)
    {
        $this->authorizeCompany($registration);
        return view('registrations.show', ['registration' => $registration->load('event.company', 'checkedInBy')]);
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->query($request)->with('event.company')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Registration No', 'Company', 'Event', 'WhatsApp', 'Checked In At', 'Submitted Data']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->registration_no,
                    $row->company->name,
                    $row->event->title,
                    $row->whatsapp_phone,
                    optional($row->checked_in_at)->toDateTimeString(),
                    json_encode($row->submitted_data),
                ]);
            }
            fclose($out);
        }, 'event-registrations.csv', ['Content-Type' => 'text/csv']);
    }

    private function query(Request $request)
    {
        $query = EventRegistration::query();
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('company_id', auth()->user()->company_id);
        }
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }

        return $query;
    }

    private function events()
    {
        $query = Event::orderBy('title');
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('company_id', auth()->user()->company_id);
        }
        return $query->get();
    }

    private function authorizeCompany(EventRegistration $registration): void
    {
        abort_if(!auth()->user()->isSuperAdmin() && $registration->company_id !== auth()->user()->company_id, 403);
    }
}
