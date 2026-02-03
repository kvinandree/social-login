<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    // Social login redirect
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    // Handle provider callback
    public function handleProviderCallback($provider)
    {
        $socialUser = Socialite::driver($provider)->stateless()->user();

        $email = $socialUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->withErrors(['email' => 'No email returned from provider.']);
        }

        $user = User::firstWhere('email', $email);

        if (! $user) {
            $user = User::create([
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? $email,
                'email' => $email,
                'password' => Hash::make(bin2hex(random_bytes(8))),
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $user = auth()->user();

        $articles = \App\Models\Content::where('type', 'article')->orderBy('id')->get();
        $videos = \App\Models\Content::where('type', 'video')->orderBy('id')->get();

        return view('dashboard', compact('articles', 'videos'));
    }

    public function updateMembership(Request $request)
    {
        $data = $request->validate([
            'membership' => ['required', 'in:Beginner,Advance,Royal'],
        ]);

        $user = auth()->user();
        $user->membership = $data['membership'];
        $user->save();

        return redirect()->route('dashboard')->with('status', 'Membership updated.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
