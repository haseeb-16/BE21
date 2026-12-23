@extends('layouts.app') @section('title','Choose a new password')
@section('content')<h2>Choose a new password</h2><form method="POST" action="{{ route('password.store') }}">@csrf
<input type="hidden" name="token" value="{{ $request->route('token') }}"><label>Email</label><input type="email" name="email" value="{{ old('email',$request->email) }}" required>
<label>New password</label><input type="password" name="password" required><label>Confirm new password</label><input type="password" name="password_confirmation" required><button>Reset password</button></form>
@endsection
