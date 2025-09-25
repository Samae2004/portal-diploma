<?php
// AL's Login Controller
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Redirect users after login based on role.
     */
    protected function authenticated(Request $request, $user)
    {

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
           
        } elseif ($user->hasRole('teacher')) {
            return redirect()->route('teacher.teacher');
        }elseif ($user->hasRole('student')) {
            return redirect()->route('student.dashboard.index');
   
        }
        return redirect()->route('login');
    }
    }
