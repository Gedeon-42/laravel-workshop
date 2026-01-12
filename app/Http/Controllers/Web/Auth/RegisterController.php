<?php

namespace App\Http\Controllers\Web\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Auth\LoginUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use League\Config\Exception\ValidationException;

class RegisterController extends Controller
{
    //
    public function register(RegisterUserRequest $request)
    {
        
        $user = User::Create([
            'email' => $request->email,
            'password' => $request->password
        ]);
        Auth::login($user);
    }


    public function login(LoginUserRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // return an error message


            return back()->with('error', 'Email Address not found');
        }

        $passwordMatches = Hash::check($request->password, $user->password);
        if (!$passwordMatches) {
            return;
        }
        Auth::Login($user);
        return redirect('');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
