<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\New_;

class AuthController extends Controller
{
 //signup(Get) ,sinup(Post), login(Get), login(Post), logout (post)

public function showSignupForm()
{
    // Show the signup form
return view('auth.signup', ['pageTitle' => 'Signup']);

}
public function signup(SignupRequest $request)
{
    $user=new User();

    $user->name=$request->input('name');
    $user->email=$request->input('email');
    $user->password=$request->input('password');
    $user->save();
    auth()->login($user);
    return redirect('/');
}

public function showLoginForm( )
{
    // Show the login form
    return view('auth.login', ['pageTitle' => 'Login']);
}

public function login(LoginRequest $request){

    $credentials = $request->only('email', 'password');

    if (auth()->attempt($credentials)) {
        // Authentication passed...
       $request->session()->regenerate();
        return redirect('/');
    
    } 
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->withInput();  


    

}

public function logout(){
    // Handle the logout request
    auth()->logout();
    return redirect('/');
  

}
}