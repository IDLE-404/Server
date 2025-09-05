<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login_form()
    {
        return view("auth.login");
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            if(in_array($user->role, ['teacher', 'dispatcher', 'head_teacher']) && is_null($user->approved_at)){
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Ваша заявка еще не одобрена администрацией.',
                ]);
            }

            $request->session()->regenerate();

            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'dispatcher':
                    return redirect()->route('dispatcher.dashboard');
                case 'manager':
                    return redirect()->route('manager.dashboard');
                case 'teacher':
                    return redirect()->route('teacher.dashboard');
                case 'student':
                    return redirect()->route('student.dashboard');
                default:
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Неизвестная роль.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Не верный логин или пароль',
        ]);
    }

    public function logout(){
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
