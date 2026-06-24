@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach(['Companies'=>$companies,'Events'=>$events,'Registrations'=>$registrations,'Checked In'=>$checkedIn] as $label=>$count)
        <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">{{ $label }}</div><div class="display-6">{{ $count }}</div></div></div></div>
    @endforeach
</div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <h5>Recent Registrations</h5>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Reg No</th><th>Event</th><th>Company</th><th>Phone</th><th>Check-in</th></tr></thead>
        <tbody>@forelse($recentRegistrations as $row)<tr><td>{{ $row->registration_no }}</td><td>{{ $row->event->title }}</td><td>{{ $row->company->name }}</td><td>{{ $row->whatsapp_phone }}</td><td>{{ $row->checked_in_at?->format('d M Y h:i A') ?: 'Pending' }}</td></tr>@empty<tr><td colspan="5" class="text-muted">No registrations yet.</td></tr>@endforelse</tbody>
    </table></div>
</div></div>
@endsection
