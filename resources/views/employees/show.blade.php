@extends('layouts.app') @section('title','Employee profile')
@section('content')<h2>Employee profile</h2>
<p><strong>Name:</strong> {{ $employee->name }}</p><p><strong>Employee code:</strong> {{ $employee->employee_code }}</p><p><strong>Email:</strong> {{ $employee->email }}</p>
<p><strong>Department:</strong> {{ $employee->department?->name ?? '—' }}</p><p><strong>Designation:</strong> {{ $employee->designation?->title ?? '—' }}</p><p><strong>Status:</strong> {{ $employee->is_active ? 'Active' : 'Inactive' }}</p>
<a class="btn secondary" href="{{ route('dashboard') }}">Back to dashboard</a>
@endsection
