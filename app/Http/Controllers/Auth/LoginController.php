<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(Request $request): RedirectResponse
    {
        $input = $request->all();

        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt(['email' => $input['email'], 'password' => $input['password']])) {
            $request->session()->regenerate();
            // dd(auth()->user());
            // Ambil user yang sedang login
            $user = auth()->user();

            // Log aktivitas
            \Log::info("User {$user->email} dengan role {$user->role_user} berhasil login.");
            \Log::info('Login Attempt', [
                'user' => $request->email,
                'ip' => $request->ip(),
                'agent' => $request->userAgent(),
            ]);


            return redirect()->intended('/home');
        } else {
            return redirect()->route('login')->with('error', 'Email atau password salah.');
        }
    }

}
