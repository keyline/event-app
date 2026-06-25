@extends('layouts.app')
@section('title','Events')
@section('actions')<a class="btn btn-primary" href="{{ route('events.create') }}">Add Event</a>@endsection
@section('content')
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Event</th><th>Company</th><th>Date</th><th>Link</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($events as $event)<tr>
<td>{{ $event->title }}<div class="small text-muted">{{ $event->venue }}</div></td><td>{{ $event->company->name }}</td><td>{{ $event->event_date->format('d M Y') }}</td>
<td><a target="_blank" href="{{ route('public.register',[$event->company->slug,$event->slug]) }}">Open</a></td><td>{{ $event->status }}</td>
<td class="text-end"><a class="btn btn-sm btn-outline-success" href="{{ route('events.attendance',$event) }}">Attendance</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('events.fields.index',$event) }}">Fields</a> <a class="btn btn-sm btn-outline-secondary" href="{{ route('events.template',$event) }}">Pass</a> <a class="btn btn-sm btn-outline-primary" href="{{ route('events.edit',$event) }}">Edit</a></td>
</tr>@endforeach
</tbody></table></div></div>{{ $events->links() }}
@endsection
