@extends('layouts.app')
@section('title','Lead Details')
@section('content')
<div class="row g-3">
<div class="col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body">
<h5>{{ $registration->registration_no }}</h5>
<p class="text-muted">{{ $registration->event->title }} / {{ $registration->company->name }}</p>
<table class="table">@foreach($registration->submitted_data as $key=>$value)<tr><th>{{ Str::headline($key) }}</th><td>{{ is_array($value) ? implode(', ',$value) : $value }}</td></tr>@endforeach</table>
</div></div></div>
<div class="col-lg-5"><div class="card border-0 shadow-sm"><div class="card-body">
<p><strong>WhatsApp:</strong> {{ $registration->whatsapp_phone }}</p>
<p><strong>Checked in:</strong> {{ $registration->checked_in_at?->format('d M Y h:i A') ?: 'No' }}</p>
@if($registration->user_photo)<p><strong>Photo</strong></p><img class="img-fluid rounded mb-3" src="{{ asset('storage/'.$registration->user_photo) }}">@endif
@if($registration->pass_image)<p><strong>Pass</strong></p><img class="img-fluid rounded" src="{{ asset('storage/'.$registration->pass_image) }}">@endif
</div></div></div>
</div>
@endsection
