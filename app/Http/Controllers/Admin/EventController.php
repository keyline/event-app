<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Event;
use App\Models\EventPassTemplate;
use App\Services\EventPassService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = $this->scoped(Event::with('company'))->latest()->paginate(15);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.form', ['event' => new Event(), 'companies' => $this->companies()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Event::create($data);
        return redirect()->route('events.index')->with('success', 'Event created.');
    }

    public function edit(Event $event)
    {
        $this->authorizeCompany($event);
        return view('events.form', ['event' => $event, 'companies' => $this->companies()]);
    }

    public function attendance(Event $event)
    {
        $this->authorizeCompany($event);

        $attendees = $event->registrations()
            ->with('checkedInBy')
            ->whereNotNull('checked_in_at')
            ->latest('checked_in_at')
            ->paginate(20);

        $totalRegistrations = $event->registrations()->count();
        $checkedInCount = $event->registrations()->whereNotNull('checked_in_at')->count();

        return view('events.attendance', [
            'event' => $event->load('company'),
            'attendees' => $attendees,
            'totalRegistrations' => $totalRegistrations,
            'checkedInCount' => $checkedInCount,
        ]);
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeCompany($event);
        $event->update($this->validated($request));
        return redirect()->route('events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeCompany($event);
        $event->delete();
        return back()->with('success', 'Event deleted.');
    }

    public function template(Event $event, EventPassService $service)
    {
        $this->authorizeCompany($event);
        $event->load('passTemplate');
        return view('events.template', ['event' => $event, 'defaultConfig' => json_encode($service->defaultConfig(), JSON_PRETTY_PRINT)]);
    }

    public function saveTemplate(Request $request, Event $event)
    {
        $this->authorizeCompany($event);
        $data = $request->validate([
            'background_image' => ['nullable', 'image', 'max:4096'],
            'config' => ['nullable', 'json'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $template = $event->passTemplate ?: new EventPassTemplate(['event_id' => $event->id]);
        if ($request->hasFile('background_image')) {
            $template->background_image = $request->file('background_image')->store('templates', 'public');
        }
        $template->config = $data['config'] ? json_decode($data['config'], true) : null;
        $template->status = $data['status'];
        $template->save();

        return back()->with('success', 'Pass template saved.');
    }

    private function validated(Request $request): array
    {
        $user = $request->user();
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'alpha_dash', 'max:255'],
            'description' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'event_time' => ['nullable'],
            'venue' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ];
        if ($user->isSuperAdmin()) {
            $rules['company_id'] = ['required', 'exists:companies,id'];
        }

        $data = $request->validate($rules);
        $data['company_id'] = $user->isSuperAdmin() ? $data['company_id'] : $user->company_id;
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);

        return $data;
    }

    private function companies()
    {
        return auth()->user()->isSuperAdmin()
            ? Company::where('status', 'active')->orderBy('name')->get()
            : Company::whereKey(auth()->user()->company_id)->get();
    }

    private function scoped($query)
    {
        return auth()->user()->isSuperAdmin() ? $query : $query->where('company_id', auth()->user()->company_id);
    }

    private function authorizeCompany(Event $event): void
    {
        abort_if(!auth()->user()->isSuperAdmin() && $event->company_id !== auth()->user()->company_id, 403);
    }
}
