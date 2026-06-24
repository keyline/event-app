@extends('layouts.app')
@section('title',$field->exists?'Edit Field':'Add Field')
@section('content')
<form class="card border-0 shadow-sm" method="post" action="{{ $field->exists ? route('events.fields.update',[$event,$field]) : route('events.fields.store',$event) }}"><div class="card-body">@csrf @if($field->exists)@method('put')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Label</label><input class="form-control" name="field_label" value="{{ old('field_label',$field->field_label) }}" required></div>
<div class="col-md-6"><label class="form-label">Field name</label><input class="form-control" name="field_name" value="{{ old('field_name',$field->field_name) }}" placeholder="auto from label"></div>
<div class="col-md-4"><label class="form-label">Type</label><select class="form-select" name="field_type">@foreach(['text','email','phone','number','textarea','select','radio','checkbox','date','photo_upload'] as $type)<option value="{{ $type }}" @selected(old('field_type',$field->field_type)===$type)>{{ $type }}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Sort order</label><input class="form-control" name="sort_order" type="number" value="{{ old('sort_order',$field->sort_order ?? 0) }}"></div>
<div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" @selected(old('status',$field->status)==='active')>Active</option><option value="inactive" @selected(old('status',$field->status)==='inactive')>Inactive</option></select></div>
<div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" name="is_required" value="1" @checked(old('is_required',$field->is_required))><label class="form-check-label">Required</label></div>
<div class="col-12"><label class="form-label">Options, one per line</label><textarea class="form-control" name="options_text" rows="4">{{ old('options_text', $field->options ? implode("\n",$field->options) : '') }}</textarea></div>
</div><button class="btn btn-primary mt-3">Save</button></div></form>
@endsection
