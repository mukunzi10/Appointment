<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use  App\Models\sectoradmin;
use RealRashid\SweetAlert\Facades\Alert;

class AutherController extends Controller
{
    //

    public function sectorStore(Request $request){
        $validator=Validator::make($request->all(),[
             'name'=>'required|string|min:3|max:20',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|confirmed|string|min:5|max:30',



        ])->validate();
        $sector=new sectoradmin();
        $sector->name=$request->name;
        $sector->email=$request->email;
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
    public function check(Request $request){
         $validator=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
            'password'=>'required|min:5|max:30',
         ],[
            'email.exists'=>'This email is Allread exit in users table',

         ]);

         $creds=$request->only('email','password');
         if(Auth::guard('sector')->attempt($creds)){

             return redirect()->route('sector.sector_admindashboard');

         }else{

            return redirect()->route('sector.login')->with('fail','Incorrect credential');
         }


    }
    public function logout(){
        Auth::guard('sector')->logout();
        return redirect('/');

    }

    //Change Password
    public function changePassword(){
        return view('sectorAdmin.changePassword');
    }
    //change Password after login
    public function changePasswordAfterLogin(Request $request){
        
        $validator=Validator::make($request->all(),[
           
            'new_password'=>'required|min:5|max:30',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator);
        }
        //updatepassword and status
        $sectoradmin= sectoradmin::find(Auth::guard('sector')->user()->id);
        $data=$sectoradmin->update(['password'=>Hash::make($request->new_password),'active_status'=>1]);
        if($data)
        {
            Alert::toast('Thank you!'.'  '.Auth::user()->name.'  '.'Your Password Changed Successfully', 'success');
            return redirect()->route('sector.sector_admindashboard')->with('success','Password Changed Successfully');
        }
        else{
            return redirect()->route('sector.change_password')->with('fail','Something went wrong,try again later');
        }

    }

}
