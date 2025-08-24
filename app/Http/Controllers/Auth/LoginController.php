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
        }

        return redirect()->route('login');
    }
}
