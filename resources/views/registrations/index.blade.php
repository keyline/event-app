@extends('layouts.app')
@section('title','Leads')
@section('actions')<a class="btn btn-outline-primary" href="{{ route('registrations.export', request()->query()) }}">Export CSV</a>@endsection
@section('content')
<form class="card border-0 shadow-sm mb-3"><div class="card-body row g-3 align-items-end">
<div class="col-md-5"><label class="form-label">Filter by event</label><select class="form-select" name="event_id"><option value="">All events</option>@foreach($events as $event)<option value="{{ $event->id }}" @selected(request('event_id')==$event->id)>{{ $event->title }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
</div></form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Reg No</th><th>Event</th><th>Phone</th><th>Submitted</th><th>Check-in</th><th></th></tr></thead><tbody>
@forelse($registrations as $row)<tr><td>{{ $row->registration_no }}</td><td>{{ $row->event->title }}</td><td>{{ $row->whatsapp_phone }}</td><td>{{ $row->created_at->format('d M Y h:i A') }}</td><td>{{ $row->checked_in_at?->format('d M Y h:i A') ?: 'Pending' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('registrations.show',$row) }}">View</a></td></tr>@empty<tr><td colspan="6" class="text-muted">No leads found.</td></tr>@endforelse
</tbody></table></div></div>{{ $registrations->links() }}
@endsection
