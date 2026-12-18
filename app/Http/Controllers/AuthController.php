<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink(['email' => $data['email']]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Si el correo existe, recibirás un enlace para restablecer la contraseña.')
            : back()->withErrors(['email' => 'No se pudo enviar el enlace. Intenta nuevamente.']);
    }

    public function showResetPassword(string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request('email')]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate(['token' => ['required'], 'email' => ['required', 'email'], 'password' => ['required', 'string', 'min:8', 'confirmed']]);
        $status = Password::reset($data, function ($user) use ($data) {
            $user->forceFill(['password' => Hash::make($data['password']), 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Contraseña actualizada. Ya puedes iniciar sesión.')
            : back()->withErrors(['email' => 'El enlace no es válido o ya expiró.']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Las credenciales no son válidas.'])->withInput();
        }
        $request->session()->regenerate();
        $company = $request->user()->companies()->wherePivot('active', true)->first();
        if (! $company) {
            Auth::logout();

            return back()->withErrors(['email' => 'Tu usuario no tiene una empresa activa.']);
        }
        $subscription = $company->subscriptions()->latest()->first();
        if ($subscription && ! $subscription->isUsable()) {
            Auth::logout();

            return back()->withErrors(['email' => 'La suscripción de esta empresa está pendiente, vencida o cancelada.']);
        }
        $request->session()->put('company_id', $company->id);
        $request->session()->put('branch_id', $request->user()->firstAccessibleBranchId($company));

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
