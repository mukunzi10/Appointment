<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\verifyUser;
use App\Mail\forgetpassword;
class UserController extends Controller
{
    public function userStore(Request $request){
        $validator=Validator::make($request->all(),[
             'name'=>'required|string|min:3|max:20',
            'email'=>'required|email|unique:users,email',
             'password' =>  ['required', 'confirmed', Password::min(8)
        ->letters()
        ->mixedCase(1)
        ->numbers(3)
        ->symbols(1)
        ]
        ])->validate();
        $user=new User();
        $user->name=$request->name;
        $user->email=$request->email;
        $user->picture='coat_of_arms_rwanda-01.png';
        $user->password=\Hash::make($request->password);
        $user->save();


        $last_id=$user->id;
        $token=$last_id.hash('sha256',\Str::random(120));
        $verifyURL=route('user.verify',['token'=>$token,'service'=>'Email_verification']);
        verifyUser::create([
            'user_id'=>$last_id,
            'token'=>$token,
        ]);
        $message='Dear<br>'. $request->name.'<br>';
        $message='Twaborereje ubutumwa kuri email, bubasaba kwemeza konti yanyu';
        $mail_data=[
            'recipient'=>$request->email,
            'fromEmail'=>$request->email,
            'fromName'=>$request->name,
            'subject'=>'Email Verification',
            'body'=>$message,
            'actionLink'=>$verifyURL,

        ];
        \Mail::send('email',$mail_data,function($message)use ($mail_data){
            $message->to($mail_data['recipient'])
                      ->from($mail_data['fromEmail'],$mail_data['fromName'])
                      ->subject($mail_data['subject']);

        });

        if($user)
        {
            return redirect()->back()->with('success','Konti yanyu yemejwe ubu mwakoresha sisitemu');

        }
        else{
             return redirect()->back()->with('fail','Something went Wrong,fails to register');

        }

    }
     public function verify(Request $request){
        $token=$request->token;
        $verifyUser=verifyUser::where('token',$token)->first();
        if(!is_null($verifyUser)){
            $user=$verifyUser->user;
            if(!$user->email_verified){
                $verifyUser->user->email_verified=1;
                $verifyUser->user->save();
                return redirect()->route('user.login')->with('success','Your Email is verified Successfuly,You can now login')->with('veririedEmail',$user->email);

            }
            else{
                return redirect()->route('user.login')->with('success','You email is email is Already verified.You can Now login')->with('verifiedEmail',$user->email);
            }

        }


    }
    public function check(Request $request){
         $validator=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
            'password'=>'required|min:5|max:30',
         ],[
            'email.exists'=>'This email is Allread exit in users table',

         ]);
         $creds=$request->only('email','password');
         if(Auth::guard('web')->attempt($creds)){
            return redirect()->route('user.home');
         }else{
            return redirect()->route('user.login')->with('fail','Incorrect credential');
         }

    }
    public function logout(){
        Auth::guard('web')->logout();
        return redirect('/');

    }
    public function userForget(){
        return view('dashboard.user.forgetPassword');
    }
    public function sendLink(Request $request){
        $validator=Validator::make($request->all(),[
            'email'=>'required|email|exists:users,email',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $token=\Str::random(120);
        \DB::table('password_resets')->insert([
            'email'=>$request->email,
            'token'=>$token,
            'created_at'=>\Carbon\Carbon::now(),
        ]);
        $actionLink=route('user.reset.form',['token'=>$token,'email'=>$request->email]);
        $body="we are received a request to reset your password,if you did not make this request,please ignore this email".$request->email."or click the link below to reset your password";
        \Mail::send('forgetPassword',['actionLink'=>$actionLink,'body'=>$body],function($message)use($request){
            $message->to($request->email,'Your Name');
            $message->subject('Reset Password');
        });
        return redirect()->back()->with('success','We have sent you a link to reset your password,please check your email');



    }
    public function showRestForm(Request $request,$token=null)
    {
        return view('dashboard.user.resetPsassword')->with(['token'=>$token,'email'=>$request->email]);
    }
    public function resetPsassword(Request $request)

    {


        $validator=Validator::make($request->all(),[
            'password' =>  ['required', 'confirmed', Password::min(8)
        ->letters()
        ->mixedCase(1)
        ->numbers(3)
        ->symbols(1)
        ]]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }
      $updatePassword=\DB::table('password_resets')->where([
            'email'=>$request->email,
            'token'=>$request->token1,
        ])->first();

        if(!$updatePassword)
        {
            return back()->withInput()->with('fail','Invalid Token');
        }else{
            $password=\Hash::make($request->password);
            User::where('email',$request->email)->update(['password'=>$password]);
            $data=\DB::table('password_resets')->where(['token'=> $request->token1,'email'=>$request->email])->delete();
            return redirect()->route('user.login')->with('success','password has been changed,Now login with new password');

        }


    }







}
