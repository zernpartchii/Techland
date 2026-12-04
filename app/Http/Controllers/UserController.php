<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //
    public function login(){
        return view('dplogin');
    }
    public function register(){
        return view('dpregister');
    }
    public function registerUser(Request $request){
        /*For Validation. To display Error message*/
        $request->validate([
            "fname"=>'required',
            "email"=>'required|email|unique:users',
            "password"=>'required'
        ]); 

        /*For saving the info in the database*/
        $user = new User();
        $user -> fname = $request->fname;
        $user -> email = $request->email;
        $user -> password = $request->password;
        $res = $user->save();

        if($res){
            return redirect()->route('dplogin')->with('success', 'You have registered successfully');
        }
        else{
            return back()->with('fail', 'Something went wrong');
        }
    }
    public function loginUser(Request $request){
        /*For Validation. To display error Message*/
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        
        /*For Authentication. Authenticate if the users input in email and password is in the database*/
        $user = User::where('email', '=', $request->email)->first();
        if($user){
            if($request->password === $user->password){
                if($user->role === 'admin'){
                    return redirect('admin/dashboard');
                }
                $request->session()->put('userID', $user->id);
                return redirect('welcom');
            }
            else{
                return back()->with('fail', 'The password does not matches.');
            }
        }
        else{
            return back()->with('fail', 'This email is not registered.');
        }
    }
    public function welcom(){
        return view('welcom');
    }

    
}
