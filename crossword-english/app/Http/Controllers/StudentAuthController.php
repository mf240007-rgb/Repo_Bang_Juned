<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentAuthController extends Controller
{
    public function create(): View
    {
        return view('student-auth', ['isRegistration' => false]);
    }

    public function register(): View
    {
        return view('student-auth', ['isRegistration' => true]);
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials + ['is_teacher' => false])) {
            return back()
                ->withErrors(['name' => 'Nama pengguna atau kata sandi tidak cocok.'])
                ->onlyInput('name');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:users,name'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        $student = User::create([
            'name' => $validated['name'],
            'password' => $validated['password'],
            'is_teacher' => false,
        ]);

        Auth::login($student);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }
}
