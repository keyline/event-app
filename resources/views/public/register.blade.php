<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $event->title }}</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-5">
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card shadow-sm border-0"><div class="card-body p-4">
<h2>{{ $event->title }}</h2><p class="text-muted">{{ $company->name }} @if($event->venue) / {{ $event->venue }} @endif</p>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="post" enctype="multipart/form-data" action="{{ route('public.register.store',[$company->slug,$event->slug]) }}">@csrf
@foreach($event->fields->where('status','active') as $field)
<div class="mb-3">
<label class="form-label">{{ $field->field_label }} @if($field->is_required)<span class="text-danger">*</span>@endif</label>
@if(in_array($field->field_type,['text','email','phone','number','date']))
<input class="form-control" name="{{ $field->field_name }}" type="{{ $field->field_type==='phone'?'text':$field->field_type }}" value="{{ old($field->field_name) }}" @required($field->is_required)>
@elseif($field->field_type==='textarea')
<textarea class="form-control" name="{{ $field->field_name }}" @required($field->is_required)>{{ old($field->field_name) }}</textarea>
@elseif($field->field_type==='select')
<select class="form-select" name="{{ $field->field_name }}" @required($field->is_required)><option value="">Choose</option>@foreach($field->options ?? [] as $option)<option @selected(old($field->field_name)===$option)>{{ $option }}</option>@endforeach</select>
@elseif($field->field_type==='radio')
@foreach($field->options ?? [] as $option)<div class="form-check"><input class="form-check-input" type="radio" name="{{ $field->field_name }}" value="{{ $option }}" @checked(old($field->field_name)===$option)> <label class="form-check-label">{{ $option }}</label></div>@endforeach
@elseif($field->field_type==='checkbox')
@foreach($field->options ?? [] as $option)<div class="form-check"><input class="form-check-input" type="checkbox" name="{{ $field->field_name }}[]" value="{{ $option }}" @checked(in_array($option, old($field->field_name, [])))> <label class="form-check-label">{{ $option }}</label></div>@endforeach
@else
<input class="form-control" name="{{ $field->field_name }}" type="file" accept="image/*" @required($field->is_required)>
@endif
</div>
@endforeach
<button class="btn btn-primary btn-lg">Submit Registration</button>
</form></div></div>
</div></div>
</div>
</body></html>
