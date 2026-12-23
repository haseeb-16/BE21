@extends('layouts.app') @section('title','Forgot password')
@section('content')<h2>Reset your password</h2><p class="muted">Enter your email address. A reset link will be generated using the configured mailer.</p>
<form method="POST" action="{{ route('password.email') }}">@csrf<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required><button>Email password reset link</button></form>
@endsection
