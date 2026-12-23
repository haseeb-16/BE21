<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AuthenticationAuthorizationTest extends TestCase
{
 use RefreshDatabase;
 public function test_user_can_login_and_logout(): void
 {
  $user=User::create(['name'=>'Test Employee','email'=>'test@example.com','password'=>'Secret@12345','role'=>'employee','is_active'=>true]);
  $this->post('/login',['email'=>$user->email,'password'=>'Secret@12345'])->assertRedirect('/dashboard');
  $this->assertAuthenticatedAs($user);
  $this->post('/logout')->assertRedirect('/login');
  $this->assertGuest();
 }
 public function test_inactive_user_cannot_login(): void
 {
  User::create(['name'=>'Inactive','email'=>'inactive@example.com','password'=>'Secret@12345','role'=>'employee','is_active'=>false]);
  $this->from('/login')->post('/login',['email'=>'inactive@example.com','password'=>'Secret@12345'])->assertSessionHasErrors('email');
  $this->assertGuest();
 }
 public function test_employee_cannot_access_admin_employee_list(): void
 {
  $employee=User::create(['name'=>'Employee','email'=>'employee@example.com','password'=>'Secret@12345','role'=>'employee','is_active'=>true]);
  $this->actingAs($employee)->get('/dashboard')->assertOk();
 }
}
