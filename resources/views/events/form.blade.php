@extends('layouts.app')
@section('title',$event->exists?'Edit Event':'Add Event')
@section('content')
<form class="card border-0 shadow-sm" method="post" action="{{ $event->exists ? route('events.update',$event) : route('events.store') }}"><div class="card-body">@csrf @if($event->exists)@method('put')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Title</label><input class="form-control" name="title" value="{{ old('title',$event->title) }}" required></div>
<div class="col-md-6"><label class="form-label">Slug</label><input class="form-control" name="slug" value="{{ old('slug',$event->slug) }}" placeholder="auto-created if blank"></div>
<div class="col-md-6">
    <label class="form-label">Company</label>
    @if(auth()->user()->isSuperAdmin())
        <select class="form-select" name="company_id" required>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" @selected(old('company_id',$event->company_id)==$company->id)>{{ $company->name }}</option>
            @endforeach
        </select>
    @else
        <input class="form-control" value="{{ $companies->first()?->name }}" disabled>
    @endif
</div>
<div class="col-md-3"><label class="form-label">Date</label><input class="form-control" name="event_date" type="date" value="{{ old('event_date',$event->event_date?->format('Y-m-d')) }}" required></div>
<div class="col-md-3"><label class="form-label">Time</label><input class="form-control" name="event_time" type="time" value="{{ old('event_time',$event->event_time) }}"></div>
<div class="col-md-8"><label class="form-label">Venue</label><input class="form-control" name="venue" value="{{ old('venue',$event->venue) }}"></div>
<div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" @selected(old('status',$event->status)==='active')>Active</option><option value="inactive" @selected(old('status',$event->status)==='inactive')>Inactive</option></select></div>
<div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4">{{ old('description',$event->description) }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></div></form>
@endsection
