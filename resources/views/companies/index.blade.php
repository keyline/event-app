@extends('layouts.app')
@section('title','Companies')
@section('actions')<a class="btn btn-primary" href="{{ route('companies.create') }}">Add Company</a>@endsection
@section('content')
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table mb-0">
<thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Status</th><th></th></tr></thead>
<tbody>@foreach($companies as $company)<tr><td>{{ $company->name }}</td><td>{{ $company->email }}</td><td>{{ $company->phone }}</td><td><span class="badge bg-{{ $company->status==='active'?'success':'secondary' }}">{{ $company->status }}</span></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('companies.edit',$company) }}">Edit</a></td></tr>@endforeach</tbody>
</table></div></div>{{ $companies->links() }}
@endsection
