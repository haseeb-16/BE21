@extends('layouts.app') @section('title','Register')
@section('content')
<h2>Create employee account</h2><p class="muted">Public registration always creates an Employee account. Only an administrator can grant admin access.</p>
<form method="POST" action="{{ route('register') }}">@csrf
<label>Name</label><input name="name" value="{{ old('name') }}" required autocomplete="name">
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="new-password">
<label>Confirm password</label><input type="password" name="password_confirmation" required autocomplete="new-password">
<button>Create account</button></form><p><a href="{{ route('login') }}">Already registered? Login</a></p>
@endsection
