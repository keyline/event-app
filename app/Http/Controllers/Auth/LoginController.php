<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        $user = User::where('email', $credentials['email'])->where('status', 'active')->first();

        if ($user && $this->passwordMatches($credentials['password'], $user)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'The provided credentials are invalid or inactive.'])->onlyInput('email');
    }

    private function passwordMatches(string $password, User $user): bool
    {
        if ($this->isBcryptHash($user->password) && Hash::check($password, $user->password)) {
            return true;
        }

        if ($this->isMd5Hash($user->password) && hash_equals($user->password, md5($password))) {
            $user->forceFill(['password' => Hash::make($password)])->save();

            return true;
        }

        return false;
    }

    private function isBcryptHash(string $hash): bool
    {
        return str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$') || str_starts_with($hash, '$2b$');
    }

    private function isMd5Hash(string $hash): bool
    {
        return (bool) preg_match('/^[a-f0-9]{32}$/i', $hash);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
