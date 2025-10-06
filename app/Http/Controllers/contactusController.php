<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact_us;
use App\Mail\ContactUsMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
class contactusController extends Controller
{
    //subbmit contact form and send email to admin email
    public function submitContactUs(Request $request)
    {
        $validator=Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns|unique:users',
            'message' => 'required|string|min:10|max:10000',
        ]);
        if($validator->fails()){
            Alert::toast('Your Email does not Exist', 'error');
            return redirect()->back()->withErrors($validator)->withInput();

        }
        if(filter_var($request->email, FILTER_VALIDATE_EMAIL)){
            $data=contact_us::create([
                'email' => $request->input('email'),
                'message' => $request->input('message')
            ]);
        $email=['message'=>$request->message,'email'=>$request->email];

        \Mail::to('karekezigustave@gmail.com', 'Admin')->send(new \App\Mail\ContactUsMail($email));
        Alert::toast('Thanks for contacting us!', 'success');
        return redirect()->back();
        }else{
            Alert::toast('Invalid Email Address!', 'error');
            return redirect()->back();
        }
    }
        //select all contact email and messages
        public function contactUsEmailView()
        {
            $data=contact_us::all();
            return view('dashboard.admin.EmailList',compact('data'));
        }
        //to read email
        public function readEmail($id)
        {
            $contact_us=contact_us::find($id);
            return view('admin.read_email',compact('contact_us'));
        }





}
