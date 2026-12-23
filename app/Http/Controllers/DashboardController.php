<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
class DashboardController extends Controller
{
 public function index(): View
 {
  $user=auth()->user();
  if ($user->isAdmin()) {
   $employees=Employee::with(['department','designation','user'])->latest()->get();
   return view('admin.dashboard',compact('employees'));
  }
  $employee=Employee::with(['department','designation'])->where('user_id',$user->id)->first();
  return view('portal.index',compact('employee'));
 }
 public function showEmployee(Employee $employee): View
 {
  Gate::authorize('view',$employee);
  $employee->load(['department','designation']);
  return view('employees.show',compact('employee'));
 }
 public function updateStatus(Employee $employee)
 {
  Gate::authorize('update',$employee);
  $employee->update(['is_active'=>!$employee->is_active]);
  if ($employee->user) $employee->user->update(['is_active'=>$employee->is_active]);
  return back()->with('success','Employee account status updated.');
 }
}
