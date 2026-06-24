@extends('layouts.app')
@section('title','Pass Template')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<h5>{{ $event->title }}</h5>
<form method="post" enctype="multipart/form-data" action="{{ route('events.template.save',$event) }}">@csrf
<div class="mb-3"><label class="form-label">Background image</label><input class="form-control" name="background_image" type="file" accept="image/*"></div>
@if($event->passTemplate?->background_image)<img class="img-thumbnail mb-3" style="max-width:260px" src="{{ asset('storage/'.$event->passTemplate->background_image) }}">@endif
<div class="mb-3"><label class="form-label">Template JSON config</label><textarea class="form-control font-monospace" name="config" rows="15">{{ old('config', $event->passTemplate?->config ? json_encode($event->passTemplate->config, JSON_PRETTY_PRINT) : $defaultConfig) }}</textarea></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active">Active</option><option value="inactive" @selected($event->passTemplate?->status==='inactive')>Inactive</option></select></div>
<button class="btn btn-primary">Save Template</button>
</form></div></div>
@endsection
