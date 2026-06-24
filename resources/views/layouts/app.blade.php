<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Event Register') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f6f7fb}.sidebar{min-height:100vh;background:#111827}.sidebar a{color:#cbd5e1;text-decoration:none;display:block;padding:.65rem 1rem;border-radius:.45rem}.sidebar a:hover,.sidebar a.active{background:#1f2937;color:#fff}.card{border-radius:8px}.table td,.table th{vertical-align:middle}
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-3">
            <h5 class="text-white mb-4">Event Register</h5>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('companies.index') }}">Companies</a>
                <a href="{{ route('admins.index') }}">Admins</a>
            @endif
            <a href="{{ route('events.index') }}">Events</a>
            <a href="{{ route('registrations.index') }}">Leads</a>
            <a href="{{ route('scanner.index') }}">QR Scanner</a>
            <form method="post" action="{{ route('logout') }}" class="mt-4">@csrf<button class="btn btn-sm btn-outline-light w-100">Logout</button></form>
        </aside>
        <main class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div><h3 class="mb-0">@yield('title')</h3><small class="text-muted">{{ auth()->user()->name }} - {{ str_replace('_',' ',auth()->user()->role) }}</small></div>
                @yield('actions')
            </div>
            @foreach(['success'=>'success','error'=>'danger','warning'=>'warning'] as $key=>$class)
                @if(session($key))<div class="alert alert-{{ $class }}">{{ session($key) }}</div>@endif
            @endforeach
            @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
