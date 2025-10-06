<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\models\citisen;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;
class frontendController extends Controller
{


    public function forestReport(){
        return view('forestadminM.citizenforestReport');


    }
    public function RegisterCitizen(){
        return view('forestadminM.registerCitizen');
    }
    public function citizenList(){
        return view('forestadminM.citizenList');
    }
    public function userprofileCreate(){
        $data=citisen::where('user_id',Auth::user()->id)->first();
        $count=citisen::where('user_id',Auth::user()->id)->count();
        if($count>0)

            {
                alert::toast('Dear '.Auth::user()->name.  'Your Profile is already Updated','success');
                return view('forestadminM.UserProfile.citizenProfile2',compact('data'));

            }
else{



        return view('forestadminM.UserProfile.citizenProfile');

    }
    }
    public function citisenrequstForm(){
        return view('forestadminM.UserProfile.citisenrequstForm');
    }
    public function forestRegistration()
    {
        return view('forestadminM.forestRegistration');

    }
    public function about_us(){
       return view('about_us');
    }
    public function contact_us(){
        return view('contact_us');
    }






}
