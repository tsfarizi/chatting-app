<?php

namespace App\Auth\Adapter;

use App\Auth\Flow\LoginUser;
use App\Auth\Flow\LogoutUser;
use App\Auth\Flow\RegisterUser;
use App\Auth\Port\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class AuthController
{
    public function __construct(
        private RegisterUser $registerUser,
        private LoginUser $loginUser,
        private LogoutUser $logoutUser,
        private UserRepositoryInterface $repository,
    ) {}

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $result = $this->registerUser->execute(
            name: $request->input('name'),
            email: $request->input('email'),
            password: $request->input('password'),
            repository: $this->repository,
        );

        if (!$result->success()) {
            return back()->withErrors(['email' => $result->error()])->withInput();
        }

        Auth::login($result->user());

        return redirect()->intended('/dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $result = $this->loginUser->execute(
            email: $request->input('email'),
            password: $request->input('password'),
            repository: $this->repository,
        );

        if (!$result->success()) {
            return back()->withErrors(['email' => $result->error()])->withInput();
        }

        Auth::login($result->user());

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        $this->logoutUser->execute();

        return redirect('/');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
