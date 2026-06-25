@extends('layouts.app')
@section('title','Event Attendance')
@section('actions')<a class="btn btn-outline-secondary" href="{{ route('events.index') }}">Back to Events</a>@endsection
@section('content')
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between gap-3">
            <div>
                <h5 class="mb-1">{{ $event->title }}</h5>
                <div class="text-muted">{{ $event->company->name }} / {{ $event->event_date->format('d M Y') }}</div>
                @if($event->venue)<div class="small text-muted">{{ $event->venue }}</div>@endif
            </div>
            <div class="text-end">
                <div class="fs-4 fw-semibold">{{ $checkedInCount }}</div>
                <div class="text-muted small">Checked in of {{ $totalRegistrations }} registrations</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Reg No</th>
                    <th>Phone</th>
                    <th>Checked In At</th>
                    <th>Scanned By</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendees as $row)
                    <tr>
                        <td>{{ $row->registration_no }}</td>
                        <td>{{ $row->whatsapp_phone }}</td>
                        <td>{{ $row->checked_in_at->format('d M Y h:i A') }}</td>
                        <td>{{ $row->checkedInBy?->name ?: 'Unknown' }}</td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('registrations.show',$row) }}">View</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">No attendance users found for this event yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $attendees->links() }}
@endsection
