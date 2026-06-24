@extends('layouts.app')
@section('title',$company->exists?'Edit Company':'Add Company')
@section('content')
<form class="card border-0 shadow-sm" method="post" action="{{ $company->exists ? route('companies.update',$company) : route('companies.store') }}"><div class="card-body">@csrf @if($company->exists)@method('put')@endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Company name</label><input class="form-control" name="name" value="{{ old('name',$company->name) }}" required></div>
        <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="{{ old('email',$company->email) }}"></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ old('phone',$company->phone) }}"></div>
        <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active" @selected(old('status',$company->status)==='active')>Active</option><option value="inactive" @selected(old('status',$company->status)==='inactive')>Inactive</option></select></div>
        <div class="col-12"><label class="form-label">Address</label><textarea class="form-control" name="address">{{ old('address',$company->address) }}</textarea></div>
    </div>
    <button class="btn btn-primary mt-3">Save</button>
</div></form>
@endsection
