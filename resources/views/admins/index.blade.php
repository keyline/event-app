@extends('layouts.app')
@section('title','Company Admins')
@section('actions')<a class="btn btn-primary" href="{{ route('admins.create') }}">Add Admin</a>@endsection
@section('content')
<div class="card border-0 shadow-sm"><table class="table mb-0"><thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($admins as $admin)<tr><td>{{ $admin->name }}</td><td>{{ $admin->email }}</td><td>{{ $admin->company?->name }}</td><td>{{ $admin->status }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admins.edit',$admin) }}">Edit</a></td></tr>@endforeach
</tbody></table></div>{{ $admins->links() }}
@endsection
