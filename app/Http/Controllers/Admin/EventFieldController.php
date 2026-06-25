<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventFieldController extends Controller
{
    public function index(Event $event)
    {
        $this->authorizeCompany($event);
        return view('fields.index', ['event' => $event->load('fields')]);
    }

    public function create(Event $event)
    {
        $this->authorizeCompany($event);
        return view('fields.form', ['event' => $event, 'field' => new EventField()]);
    }

    public function store(Request $request, Event $event)
    {
        $this->authorizeCompany($event);
        $data = $this->validated($request);
        $data['event_id'] = $event->id;
        $data['field_name'] = $data['field_name'] ?: $this->normalizeFieldName($data['field_label']);
        EventField::create($data);
        return redirect()->route('events.fields.index', $event)->with('success', 'Field created.');
    }

    public function edit(Event $event, EventField $field)
    {
        $this->authorizeField($event, $field);
        return view('fields.form', compact('event', 'field'));
    }

    public function update(Request $request, Event $event, EventField $field)
    {
        $this->authorizeField($event, $field);
        $data = $this->validated($request);
        $data['field_name'] = $data['field_name'] ?: $this->normalizeFieldName($data['field_label']);
        $field->update($data);
        return redirect()->route('events.fields.index', $event)->with('success', 'Field updated.');
    }

    public function destroy(Event $event, EventField $field)
    {
        $this->authorizeField($event, $field);
        $field->delete();
        return back()->with('success', 'Field deleted.');
    }

    private function validated(Request $request): array
    {
        $request->merge([
            'field_name' => $this->normalizeFieldName($request->input('field_name')),
        ]);

        $data = $request->validate([
            'field_label' => ['required', 'string', 'max:255'],
            'field_name' => ['nullable', 'alpha_dash', 'max:255'],
            'field_type' => ['required', 'in:text,email,phone,number,textarea,select,radio,checkbox,date,photo_upload'],
            'is_required' => ['nullable', 'boolean'],
            'options_text' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $data['is_required'] = $request->boolean('is_required');
        $data['options'] = collect(preg_split('/\r\n|\r|\n/', (string) ($data['options_text'] ?? '')))
            ->map(fn ($item) => trim($item))->filter()->values()->all() ?: null;
        unset($data['options_text']);

        return $data;
    }

    private function normalizeFieldName(?string $fieldName): ?string
    {
        if ($fieldName === null || trim($fieldName) === '') {
            return null;
        }

        return Str::of($fieldName)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->replaceMatches('/_+/', '_')
            ->trim('_')
            ->toString();
    }

    private function authorizeField(Event $event, EventField $field): void
    {
        $this->authorizeCompany($event);
        abort_unless($field->event_id === $event->id, 404);
    }

    private function authorizeCompany(Event $event): void
    {
        abort_if(!auth()->user()->isSuperAdmin() && $event->company_id !== auth()->user()->company_id, 403);
    }
}
