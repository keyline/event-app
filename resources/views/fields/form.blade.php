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
<script>
document.addEventListener('DOMContentLoaded', () => {
    const label = document.querySelector('[name="field_label"]');
    const fieldName = document.querySelector('[name="field_name"]');
    const form = fieldName?.closest('form');

    if (!label || !fieldName || !form) {
        return;
    }

    const formatFieldName = (value, trimEnd = false) => {
        let formatted = value
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '_')
            .replace(/_+/g, '_')
            .replace(/^_+/, '');

        return trimEnd ? formatted.replace(/_+$/, '') : formatted;
    };

    fieldName.dataset.autoFromLabel = fieldName.value.trim() === '' ? '1' : '0';

    label.addEventListener('input', () => {
        if (fieldName.dataset.autoFromLabel === '1') {
            fieldName.value = formatFieldName(label.value, true);
        }
    });

    fieldName.addEventListener('input', () => {
        const cursor = fieldName.selectionStart;
        const beforeLength = fieldName.value.length;
        fieldName.value = formatFieldName(fieldName.value);
        fieldName.dataset.autoFromLabel = fieldName.value.trim() === '' ? '1' : '0';

        if (cursor !== null) {
            const offset = beforeLength - fieldName.value.length;
            fieldName.setSelectionRange(Math.max(cursor - offset, 0), Math.max(cursor - offset, 0));
        }
    });

    form.addEventListener('submit', () => {
        fieldName.value = formatFieldName(fieldName.value || label.value, true);
    });
});
</script>
@endsection
