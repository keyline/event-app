@extends('layouts.app')
@section('title',$admin->exists?'Edit Admin':'Add Admin')
@section('content')
<form class="card border-0 shadow-sm" method="post" action="{{ $admin->exists ? route('admins.update',$admin) : route('admins.store') }}"><div class="card-body">@csrf @if($admin->exists)@method('put')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ old('name',$admin->name) }}" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="{{ old('email',$admin->email) }}" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ old('phone',$admin->phone) }}"></div>
<div class="col-md-6"><label class="form-label">Password</label><input class="form-control" name="password" type="password" {{ $admin->exists ? '' : 'required' }}></div>
<div class="col-md-6"><label class="form-label">Company</label><select class="form-select" name="company_id" required>@foreach($companies as $company)<option value="{{ $company->id }}" @selected(old('company_id',$admin->company_id)==$company->id)>{{ $company->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" @selected(old('status',$admin->status)==='active')>Active</option><option value="inactive" @selected(old('status',$admin->status)==='inactive')>Inactive</option></select></div>
</div><button class="btn btn-primary mt-3">Save</button></div></form>
@endsection
