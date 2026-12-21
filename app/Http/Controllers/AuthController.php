<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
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
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'name.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda hubung, atau apostrof.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = new User;
        $user->name = $data['name'];
        $user->email = strtolower(trim($data['email']));
        $user->password = Hash::make($data['password']);
        $user->role = User::ROLE_CUSTOMER;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'max:64'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.max' => 'Kata sandi maksimal 64 karakter.',
        ]);

        $credentials = [
            'email' => strtolower(trim($data['email'])),
            'password' => $data['password'],
        ];

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah atau tidak valid.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();
        $user = $request->user();

        if ($user->role === User::ROLE_CUSTOMER && $user->is_blocked) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun pelanggan ini diblokir. Hubungi pihak HikeTech.'])
                ->withInput($request->only('email'));
        }

        return redirect()->intended('/');
    }

    public function showForgotPassword(): View
    {
        return view('auth.lupa-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
        ]);

        $email = strtolower(trim($data['email']));
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => Hash::make($token), 'created_at' => now()],
        );
        $request->session()->flash('password_reset_simulation', [
            'email' => $email,
            'url' => route('password.reset', ['token' => $token, 'email' => $email]),
        ]);

        return redirect()->route('password.request');
    }

    public function showResetForm(Request $request, string $token): View
    {
        $email = $request->query('email');
        $email = \is_string($email) ? strtolower(trim($email)) : '';

        return view('auth.reset-password', [
            'email' => $email,
            'token' => $token,
            'linkIsValid' => $this->hasValidResetToken($email, $token),
        ]);
    }

    public function resetPassword(Request $request, string $token): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc', 'max:254'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.max' => 'Kata sandi maksimal 64 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $email = strtolower(trim($data['email']));
        $resetSucceeded = DB::transaction(function () use ($data, $email, $token): bool {
            $reset = DB::table('password_reset_tokens')
                ->where('email', $email)
                ->lockForUpdate()
                ->first();
            $user = User::where('email', $email)->lockForUpdate()->first();

            if (! $user || ! $this->isValidResetRecord($reset, $token)) {
                return false;
            }

            $user->password = Hash::make($data['password']);
            $user->save();
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return true;
        });

        if (! $resetSucceeded) {
            return back()
                ->withErrors(['email' => 'Link reset tidak valid, kedaluwarsa, atau akun tidak ditemukan.'])
                ->withInput($request->only('email'));
        }

        if (Auth::user()?->email === $email) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function hasValidResetToken(string $email, string $token): bool
    {
        $reset = DB::table('password_reset_tokens')->where('email', $email)->first();

        return $this->isValidResetRecord($reset, $token);
    }

    private function isValidResetRecord(?object $reset, string $token): bool
    {
        if (! $reset || ! $reset->created_at || ! Hash::check($token, $reset->token)) {
            return false;
        }

        return Carbon::parse($reset->created_at)
            ->addMinutes(config('auth.passwords.users.expire', 30))
            ->isFuture();
    }
}
