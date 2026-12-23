@extends('layouts.app') @section('title','Admin dashboard')
@section('content')<h2>Administrator dashboard</h2><p>Signed in as <strong>{{ auth()->user()->name }}</strong> (Admin).</p><h3>Employee accounts</h3>
<table><thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($employees as $employee)<tr><td>{{ $employee->name }}</td><td>{{ $employee->email }}</td><td>{{ $employee->department?->name ?? '—' }}</td><td>{{ $employee->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('employees.show',$employee) }}">View</a>
<form class="inline" method="POST" action="{{ route('employees.toggle-status',$employee) }}">@csrf @method('PATCH')<button class="secondary">{{ $employee->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>
@empty<tr><td colspan="5">No employee records found.</td></tr>@endforelse</tbody></table>
@endsection
