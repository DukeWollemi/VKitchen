<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Session;

class CustomAuthController extends Controller
{
    //
    public function registration() {
        return view('auth.registration');
    }

    public function index() {
        return view('auth.login');
    }

    public function customLogin(Request $request) {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        if(Auth::attempt($credentials)) {
            return redirect()->intended('/recipes')->with('success', 'Logged in successfully!');
        }
        
        return redirect('login')->withErrors([
            'login_error' => 'Email or password is incorrect',
        ]);
    }

    public function signOut() {
        session()->flush();
        Auth::logout();
        
        return Redirect('login');
    }

    public function customRegistration(Request $request) {
        $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6'
        ]);

        $user = $this->create($request->all());

        Auth::login($user);

        return redirect("/recipes")->withSuccess('Signed in successfully');
    }

    public function create(array $data) {
        return User::create([
            'username' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
