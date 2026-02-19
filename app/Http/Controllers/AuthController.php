<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;


use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }
    

    public function register()
    {
              
        return view('admin.register');
    }
    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        $user = User::where('email', $request->post('email'))->first();
    
        if ($user) {
            if (Hash::check($request->post('password'), $user->password)) {
                Auth::login($user);
                return redirect("/dashboard");
            } else {
                $request->session()->flash('password', 'Invalid password. Please try again.');
                return redirect("/login");
            }
        } else {
            $request->session()->flash('email', 'Email not match. Please try valid email.');
            $request->session()->flash('password', 'Invalid password. Please try again.');
            return redirect("/login");
        }
    }

    public function postRegister(Request $request)
    {  
        request()->validate([
        'name' => 'required',
        'email' => 'required',
        'password' => 'required|min:6',
        ]);
         
        $all_data = $request->all();
       
        $check = $this->create($all_data);
       
        return Redirect::to("/login")->withSuccess('Great! You have Successfully Registerd.');
    }
    public function create(array $all_data)
    {
      return User::create([
        'name' => $all_data['name'],
        'email' => $all_data['email'],
        'password' => Hash::make($all_data['password'])
      ]);
    }
 

public function adminHome()
{

    return view('admin.home');
}
    public function logout() {
        Auth::logout();
        Session::flush(); 
     Cookie::queue(Cookie::forget('loggedin_user'));
        return redirect('/');
    }
}
