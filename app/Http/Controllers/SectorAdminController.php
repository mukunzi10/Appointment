<?php

namespace App\Http\Controllers\sector;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\sectoradmin;

class sectorController extends Controller
{
    public function sectorStore(Request $request){
        $validator=Validator::make($request->all(),[
             'name'=>'required|string|min:3|max:20',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:5|max:30',
            'phone'=>'required|string|min:10|max:10',
            'province'=>'required|string|min:3|max:20',
            'district'=>'required|string|min:3|max:20',
            'sector'=>'required|string|min:3|max:20',
            'picture'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',



        ])->validate();

        $sector=new sectoradmin();
        $sector->name=$request->name;
        $sector->email=$request->email;
        $sector->province=$request->province;
        $sector->district=$request->district;
        $sector->sector=$request->sector;
        $sector->phone=$request->phone;
        $sector->picture='pro.png';
        $sector->password=Hash::make($request->password);
        $sector->save();
        if($sector)
        {
            return redirect()->back()->with('success','You need to verify you Account. we have send you an Activation link,please check your email');

        }
        else{
             return redirect()->back()->with('fail','Something went Wrong,fails to register');

        }

    }
   function info(){
    return view('dashboard.sector.homesector');
   }
    public function checkauth(Request $request){
         $validator=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
            'password'=>'required|min:5|max:30',
         ],[
            'email.exists'=>'This email is Allread exit in users table',

         ]);
         $creds=$request->only('email','password');
         if(Auth::guard('sector')->attempt($creds)){

            return redirect()->route('sectordashboard');
         }else{
            return redirect()->route('admin.login')->with('fail','Incorrect credential');
         }

    }
    public function logout(){
        Auth::guard('sector')->logout();
        return redirect('/');

    }


}
