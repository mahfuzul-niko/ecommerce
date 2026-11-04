<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Get the login username to be used by the controller.
     */
    public function username(): string
    {
        return request()->has('login') ? 'login' : 'email';
    }

    /**
     * Get the needed authorization credentials from the request.
     * Allows logging in using email, username, or phone number.
     *
     * @return array<string, mixed>
     */
    protected function credentials(Request $request): array
    {
        $login = (string) ($request->input($this->username()) ?? $request->input('login') ?? $request->input('email'));

        $user = User::where('email', $login)
            ->orWhere('username', $login)
            ->orWhere('phone', $login)
            ->first();

        return [
            'email' => $user?->email ?? $login,
            'password' => $request->input('password'),
        ];
    }

    /**
     * Where to redirect users after login based on their role.
     */
    public function redirectTo(): string
    {
        return match (Auth::user()?->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'agent' => route('admin.agent-test', absolute: false),
            default => '/home',
        };
    }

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
}
