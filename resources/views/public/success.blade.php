<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Registration Complete</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-5"><div class="row justify-content-center"><div class="col-lg-7">
<div class="card border-0 shadow-sm"><div class="card-body p-4 text-center">
<h2 class="text-success">Registration successful</h2>
<p class="text-muted">Your registration number is <strong>{{ $registration->registration_no }}</strong>.</p>
@if($registration->pass_image)
<div class="mb-3">
    <img class="img-fluid rounded border" src="{{ asset('storage/'.$registration->pass_image) }}" alt="Generated event pass">
</div>
<a class="btn btn-outline-primary btn-sm mb-3" href="{{ asset('storage/'.$registration->pass_image) }}" target="_blank">Open Pass</a>
@endif
<p class="mb-0">Your pass has been prepared for {{ $registration->event->title }}.</p>
</div></div>
</div></div></div></body></html>
