<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TeacherAuthController extends Controller
{
    public function create(): View
    {
        return view('teacher-login');
    }

    public function register(): View
    {
        return view('teacher-register');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['name' => 'Nama atau kata sandi tidak cocok.'])
                ->onlyInput('name');
        }

        if (! $request->user()->is_teacher) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['name' => 'Akun ini tidak memiliki akses guru.'])
                ->onlyInput('name');
        }

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $teacher = User::create([
            'name' => $validated['name'],
            'password' => $validated['password'],
            'is_teacher' => true,
        ]);

        Auth::login($teacher);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
