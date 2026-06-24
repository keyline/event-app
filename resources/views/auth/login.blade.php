<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm"><div class="card-body p-4">
                <h3 class="mb-1">Event Register</h3><p class="text-muted">Login to manage events and attendance.</p>
                @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                <form method="post" action="{{ route('login.store') }}">@csrf
                    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="{{ old('email') }}" required></div>
                    <div class="mb-3"><label class="form-label">Password</label><input class="form-control" name="password" type="password" required></div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Default: superadmin@example.com / password123</p>
            </div></div>
        </div>
    </div>
</div>
</body>
</html>
