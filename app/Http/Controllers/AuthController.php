<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'max:64'],
        ]);

        $email = strtolower(trim($credentials['email']));
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        if ($user->is_blocked) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Akun pelanggan ini diblokir. Hubungi pihak HikeTech.',
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->role === User::ROLE_ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === User::ROLE_EMPLOYEE) {
            return redirect()->route('staff.home');
        }

        return redirect()->route('home');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $emailInput = $request->input('email');
        if (\is_string($emailInput)) {
            $request->merge(['email' => strtolower(trim($emailInput))]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', "regex:/^[\pL\pM][\pL\pM\s'.-]*$/u"],
            'email' => ['required', 'email:rfc', 'max:254', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed'],
        ], [
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = new User;
        $user->name = $data['name'];
        $user->email = strtolower(trim($data['email']));
        $user->password = $data['password'];
        $user->role = User::ROLE_CUSTOMER;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function showForgotPassword(): View
    {
        return view('auth.lupa-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
        ]);

        $email = strtolower(trim($request->input('email')));
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Email tidak terdaftar.',
            ]);
        }

        $token = Password::createToken($user);
        $url = route('password.reset', ['token' => $token, 'email' => $email]);

        return redirect()->route('password.request')->with('password_reset_simulation', [
            'email' => $email,
            'url' => $url,
        ]);
    }

    public function showResetForm(Request $request, string $token): View
    {
        $email = (string) $request->query('email', '');
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->first();

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
            'linkIsValid' => $record !== null && Hash::check($token, $record->token),
        ]);
    }

    public function resetPassword(Request $request, string $token): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed'],
        ]);

        $status = Password::reset([
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
            'password_confirmation' => $request->input('password_confirmation'),
            'token' => $token,
        ], function (User $user) use ($request) {
            $user->password = $request->input('password');
            $user->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk.');
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}