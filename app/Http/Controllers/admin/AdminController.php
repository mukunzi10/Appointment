<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\admin;

class AdminController extends Controller
{
    public function adminStore(Request $request){
        $validator=Validator::make($request->all(),[
             'name'=>'required|string|min:3|max:20',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|confirmed|string|min:5|max:30',



        ])->validate();
        $admin=new admin();
        $admin->name=$request->name;
        $admin->email=$request->email;
        $admin->picture='pro.png';
        $admin->password=Hash::make($request->password);
        $admin->save();

        if($admin)
        {
            return redirect()->back()->with('success','You need to verify you Account. we have send you an Activation link,please check your email');

        }
        else{
             return redirect()->back()->with('fail','Something went Wrong,fails to register');

        }

    }
   function info(){
    return view('dashboard.admin.homeadmin');
   }
    public function check(Request $request){
         $validator=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
            'password'=>'required|min:5|max:30',
         ],[
            'email.exists'=>'This email is Allread exit in users table',

         ]);
         $creds=$request->only('email','password');
         if(Auth::guard('admin')->attempt($creds)){
                
            return redirect()->route('admin.admindashboard');
         }else{
            return redirect()->route('admin.login')->with('fail','Incorrect credential');
         }

    }
    public function logout(){
        Auth::guard('admin')->logout();
        return redirect('/');

    }


}
