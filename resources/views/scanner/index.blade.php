@extends('layouts.app')
@section('title','QR Check-in')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="post" action="{{ route('scanner.check') }}">@csrf
<div class="mb-3"><label class="form-label">QR token</label><input class="form-control form-control-lg" name="qr_token" autofocus required placeholder="Scan or paste token"></div>
<button class="btn btn-primary">Validate and Check In</button>
</form>
<hr>
<p class="text-muted mb-0">Most USB QR scanners type the token into this box and press Enter automatically.</p>
</div></div>
@endsection
