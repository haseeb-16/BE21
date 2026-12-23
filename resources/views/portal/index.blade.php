@extends('layouts.app') @section('title','Employee dashboard')
@section('content')<h2>Employee dashboard</h2><p>Welcome, <strong>{{ auth()->user()->name }}</strong>.</p>
@if($employee)<p><a class="btn" href="{{ route('employees.show',$employee) }}">View my employee profile</a></p>@else
<p class="muted">Your login is active, but an employee profile has not yet been linked. Ask an administrator to link an employee record with your email address.</p>@endif
@endsection
