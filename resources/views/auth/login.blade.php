@extends('layouts.app') @section('title','Login')
@section('content')
<h2>Sign in</h2><form method="POST" action="{{ route('login.store') }}">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
<label>Password</label><input type="password" name="password" required autocomplete="current-password">
<label style="font-weight:normal"><input style="width:auto" type="checkbox" name="remember" value="1"> Remember me</label>
<button type="submit">Login</button></form>
<p><a class="link" href="{{ route('password.request') }}">Forgot your password?</a></p><p class="muted">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
@endsection
