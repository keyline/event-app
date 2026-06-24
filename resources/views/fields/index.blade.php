@extends('layouts.app')
@section('title','Registration Fields')
@section('actions')<a class="btn btn-primary" href="{{ route('events.fields.create',$event) }}">Add Field</a>@endsection
@section('content')
<div class="mb-3"><a href="{{ route('events.index') }}">Back to events</a> <span class="text-muted">/ {{ $event->title }}</span></div>
<div class="card border-0 shadow-sm"><table class="table mb-0"><thead><tr><th>Label</th><th>Name</th><th>Type</th><th>Required</th><th>Order</th><th></th></tr></thead><tbody>
@foreach($event->fields as $field)<tr><td>{{ $field->field_label }}</td><td>{{ $field->field_name }}</td><td>{{ $field->field_type }}</td><td>{{ $field->is_required?'Yes':'No' }}</td><td>{{ $field->sort_order }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('events.fields.edit',[$event,$field]) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>
@endsection
