<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

use function Pest\Laravel\session;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function Register(Request $request)
    {
        //returns key value pair
        $validated = $request->validate([
            'name' => 'required|string|max:225',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create($validated);

        // Authenticate, create session cookie and log user in 
        Auth::login($user);

        return redirect()->route('ninjas.index');
    }

    public function Login(Request $request)
    {
        // return view('auth.login');
        //returns key value pair
        $validated = $request->validate([
            'email' => 'required|email|max:50',
            'password' => 'required|string|max:255'
        ]);

        if (Auth::attempt($validated)) {
            //create new session id for a newly authenticated user. Keeps all session data in tact and provides a more secure session environment for the user
            $request->session()->regenerate();
            return redirect()->route('ninjas.index');
        }

        throw ValidationException::withMessages([
            'credentials' => 'Password or Email is incorrect'
        ]);
    }

    public function Logout(Request $request)
    {
        Auth::logout();

        //completely destroys the current session to prevent session fixation (prevent another user from using your session, if they somehow knew your session id)
        $request->session()->invalidate();
        // Regenerate the CSRF token that's not linked to the old session. Ensure ssubsequent requests are using fresh CSRF token on the same browser
        $request->session()->regenerateToken();

        return redirect()->route('ninjas.index');
    }
}
