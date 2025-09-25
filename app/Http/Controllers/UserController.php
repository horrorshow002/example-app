<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    public function login(Request $request) 
    {
        $incomingFields = $request->validate(
            [
                'loginname' => ['required', 'min:5'],
                'loginpassword' => ['required', 'min:2']
            ]);

        if(auth()->attempt(['name' => $incomingFields['loginname'], 'password' => $incomingFields['loginpassword']])) 
            {
                $request->session()->regenerate();
            }

        return redirect('/');

    }

    public function logout()
    {
        auth()->logout();
        return redirect('/');
    }

    public function register(Request $request){
        $incomingFields = $request->validate(
            [
                'email' => ['required', 'email', Rule::unique('users', 'email')],
                'name' => ['required', 'min:5', Rule::unique('users', 'name')],
                'password' => ['required', 'min:2']
            ]);

            $incomingFields['password'] = bcrypt($incomingFields['password']);
            $user = User::create($incomingFields);
            auth()->login($user);
            return redirect('/');
    }
}
