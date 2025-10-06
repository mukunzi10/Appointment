<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use App\Models\sectoradmin;
use App\Models\citisen;
use Illuminate\Support\Facades\DB;
use App\Models\forest;
class sectorBackController extends Controller
{
    //
    //index
    public function index()
    {

        $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','failed')
        ->orderByDesc('payments.id')
        ->get();
        $data1=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','successful')
        ->orderByDesc('payments.id')
        ->get();
        $count=citisen::count();
        $paymentFailled=$data->count();
        $count=citisen::count();
        $countForest=forest::count();
        $pymentdone=$data1->count();
        $phone=DB::table('citisens')->get();
        return view('sectorAdmin.dashboard',compact('notifications','data1','data','count','countForest','phone','pymentdone','paymentFailled'));
    }
    public function getPendigSector()
{

    $AlertType = 'success';
    $data=DB::table('forests')
    ->join('citisens', 'citisens.id','forests.citizen_id')
    ->where('forests.status',0)
    ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)->get();
    Alert::toast('Those are  panding cities', 'info');
     return view('sectorAdmin.getpanding',compact('data'));

}
    public  function indexAction1(){

        $data=DB::table('forests')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('forests.status',1)
        ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)->get();
        $AlertType = 'success';
        Alert::toast('Those are  Aproved cities', 'success');
        return view('sectorAdmin.provedForest',compact('data'));
    }
    public function getpaymentsDoneSector(){
        $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','successful')
       ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
        ->orderByDesc('payments.id')
        ->get();
        return view('sectorAdmin.paymentSuccessReport',compact('data'));
    }
    public function getpaymentsFailsSector(){
        $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','failed')
        ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
        ->orderByDesc('payments.id')
        ->get();
        return view('sectorAdmin.failuredPayment',compact('data'));
    }
    public function sectorStore(Request $request){
    

        $validator=Validator::make($request->all(),[
             'name'=>'required|string|min:3|max:20',
             'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:5|max:30',
            'phone'=>'required|string|min:10|max:10',
            'province'=>'required|string|min:3|max:20',
            'district'=>'required|string|min:3|max:20',
            'sector'=>'required|string|min:3|max:20',
            'picture'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',]);
        if($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
            }
   

        $sector=new sectoradmin();
        $sector->name=$request->name;
        $sector->email=$request->email;
        $sector->province=$request->province;
        $sector->district=$request->district;
        $sector->sector=$request->sector;
        $sector->phone=$request->phone;
        $sector->picture='pro.png';
        $sector->password=Hash::make($request->password);
        $sector->status=1;
        $sector->save();

        if($sector)
        {
            $key1=config('app.sms_key');

            $key1=config('app.sms_key');

                $response=Http::withHeaders([
                    'x-api-key'=>$key1
                ])->post('https://api.mista.io/sms',[
                    'to'=>'25'.$request->phone,
                    'from'=>'E-Notifier',
                    'unicode'=>'0',
                    'sms'=>'Dear/Sur '.$request->name.' Your User email is'.$request->email.'<br>'.'password :'.$request->password.'<br>'.'Thank your!',
                    'action'=>'send-sms'
                ]);
            return redirect()->back()->with('success','You need to verify you Account. we have send you an Activation link,please check your email');

        }
        else{
             return redirect()->back()->with('fail','Something went Wrong,fails to register');

        }
    }

}
