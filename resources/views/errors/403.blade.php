@extends('layouts.app') @section('title','Forbidden')
@section('content')<h2>403 – Unauthorized</h2><p>You do not have permission to access this resource.</p><a class="btn" href="{{ route('dashboard') }}">Return to dashboard</a>@endsection
