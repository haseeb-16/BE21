<?php
namespace Database\Seeders;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
 public function run(): void
 {
  $engineering=Department::firstOrCreate(['name'=>'Engineering']);
  $hr=Department::firstOrCreate(['name'=>'Human Resources']);
  $developer=Designation::firstOrCreate(['title'=>'Software Engineer']);
  $hrOfficer=Designation::firstOrCreate(['title'=>'HR Officer']);
  $admin=User::updateOrCreate(['email'=>'admin@example.com'],['name'=>'System Admin','password'=>Hash::make('Admin@12345'),'role'=>'admin','is_active'=>true]);
  $ayesha=User::updateOrCreate(['email'=>'ayesha@example.com'],['name'=>'Ayesha Khan','password'=>Hash::make('Employee@12345'),'role'=>'employee','is_active'=>true]);
  $ali=User::updateOrCreate(['email'=>'ali@example.com'],['name'=>'Ali Raza','password'=>Hash::make('Employee@12345'),'role'=>'employee','is_active'=>false]);
  Employee::updateOrCreate(['employee_code'=>'EMP-0001'],['user_id'=>$ayesha->id,'name'=>'Ayesha Khan','email'=>'ayesha@example.com','department_id'=>$engineering->id,'designation_id'=>$developer->id,'is_active'=>true]);
  Employee::updateOrCreate(['employee_code'=>'EMP-0002'],['user_id'=>$ali->id,'name'=>'Ali Raza','email'=>'ali@example.com','department_id'=>$hr->id,'designation_id'=>$hrOfficer->id,'is_active'=>false]);
 }
}
