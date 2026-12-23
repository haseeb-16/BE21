<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
class AuthenticatedSessionController extends Controller
{
 public function create(): View { return view('auth.login'); }
 public function store(Request $request): RedirectResponse
 {
  $credentials=$request->validate(['email'=>['required','email'],'password'=>['required','string'],'remember'=>['nullable','boolean']]);
  if (! Auth::attempt(['email'=>$credentials['email'],'password'=>$credentials['password'],'is_active'=>true], $request->boolean('remember'))) {
   throw ValidationException::withMessages(['email'=>'The provided credentials are invalid or the account is inactive.']);
  }
  $request->session()->regenerate();
  return redirect()->intended(route('dashboard'))->with('success','Welcome back!');
 }
 public function destroy(Request $request): RedirectResponse
 {
  Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken();
  return redirect()->route('login')->with('success','You have been logged out.');
 }
}
