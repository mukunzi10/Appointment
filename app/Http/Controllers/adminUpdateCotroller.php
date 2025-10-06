<?php

namespace App\Http\Controllers;

use App\Models\annaunciment;
use Illuminate\Http\Request;

use  App\Models\citisen;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Http;
use  Illuminate\Support\Facades\Session;
use App\Models\sectoradmin;
class adminUpdateCotroller extends Controller

{
public  function indexAction(){
    //$data= forest::where('status',1)->get();
    $data=DB::table('forests')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('forests.status',1)->get();
    $AlertType = 'success';
    Alert::toast('Those are  Aproved cities', 'success');
    return view('dashboard.admin.provedForest',compact('data'));
}
public function getPendig()
{

    $AlertType = 'success';
    $data=DB::table('forests')
    ->join('citisens', 'citisens.id','forests.citizen_id')
    ->where('forests.status',0)->get();
    Alert::toast('Those are  panding cities', 'info');
     return view('dashboard.admin.getpanding',compact('data'));
}
public function getpaymentsDone(){
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','successful')
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.paymentSuccessReport',compact('data'));
}
public function getpaymentsFails(){
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','failed')
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.failuredPayment',compact('data'));
}
//failed  payment  by  year this year
public function  getpaymentsFailsByYear(){

    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    //->where('payments.status','successful')
    ->whereYear('payments.created_at', date('Y'))
    ->orderByDesc('payments.id')
    ->get();
    Alert::toast('report of year is fetched successfully', 'success');
    return view('dashboard.admin.PaymentReport',compact('data'));
    //return view('dashboard.admin.failuredPayment',compact('data'));
}
//failed  payment  by  year this month
public function  getpaymentsSuccessByMonth(){
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','successful')
    ->whereMonth('payments.created_at', date('m'))
    ->orderByDesc('payments.id')
    ->get();
    Alert::toast('report of Month is fetched successfully', 'success');
    return view('dashboard.admin.PaymentReport',compact('data'));

}
//failed  payment  by  year this week
public function  getpaymentsFailsByWeek(){
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    //->where('payments.status','successful')
    ->whereBetween('payments.created_at', [now()->startOfWeek(), now()->endOfWeek()])
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.PaymentReport',compact('data'));

}
//failed  payment  by  year this day
public function  getpaymentsSuccessByDay(){
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','successful')
    ->whereDate('payments.created_at', date('Y-m-d'))
    ->orderByDesc('payments.id')
    ->get();
    Alert::toast('report of day is fetched successfully', 'success');
    return view('dashboard.admin.PaymentReport',compact('data'));

}




// public function getpaymentsFailsByYear(Request $request){
//     $year=$request->year;
//     return  $data=DB::table('payments')
//     ->join('forests', 'forests.id','payments.forest_id')
//     ->join('citisens', 'citisens.id', 'forests.citizen_id')
//     ->where('payments.status','successful')
//     ->whereYear('payments.created_at',$year)
//     ->orderByDesc('payments.id')
//     ->get();
//     return view('dashboard.admin.PaymentReport',compact('data'));
//     return view('dashboard.admin.failuredPayment',compact('data'));
// }
//failed  payment  by last payment year
public function getpaymentsFailsByLastPaymentYear(Request $request){
    $year=$request->year;
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','failed')
    ->whereYear('payments.updated_at',$year)
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.failuredPayment',compact('data'));
}


//failed  payment  by  last payment month

// public function getpaymentsFailsByLastPaymentMonth(Request $request){
//     $month=$request->month;
//     $data=DB::table('payments')
//     ->join('forests', 'forests.id','payments.forest_id')
//     ->join('citisens', 'citisens.id', 'forests.citizen_id')
//     ->where('payments.status','failed')
//     ->whereMonth('payments.updated_at',$month)
//     ->orderByDesc('payments.id')
//     ->get();
//     return view('dashboard.admin.failuredPayment',compact('data'));
// }

//failed  payment  by  day
public function getpaymentsFailsByDay(Request $request){
    $day=$request->day;
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','failed')
    ->whereDay('payments.created_at',$day)
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.failuredPayment',compact('data'));
}
//failed  payment  by  last payment day
public function getpaymentsFailsByLastPaymentDay(Request $request){
    $day=$request->day;
    $data=DB::table('payments')
    ->join('forests', 'forests.id','payments.forest_id')
    ->join('citisens', 'citisens.id', 'forests.citizen_id')
    ->where('payments.status','failed')
    ->whereDay('payments.updated_at',$day)
    ->orderByDesc('payments.id')
    ->get();
    return view('dashboard.admin.failuredPayment',compact('data'));
}


public function createmessage(Request  $request)
    {
        //citisen get data order by desc
        $value=citisen::get();
     //$value=citisen::get()->orderBy('id','desc');
     $validator=Validator::make($request->all(),[
        'message' => ['required'],
        'title' =>['required'],
        'phone' =>['required'],]);
        //return  $request->all();

        if($validator->fails())
        {
            Alert::toast('Information not Provided', 'info');
            return redirect()->back();
        }

      Session::put('title', $request->title);
     Session::put('message', $request->message);
    $size = count(collect($request)->get('phone'));
    for ($i =0; $i <$size; $i++) {

        $data= new annaunciment();
           $data->phone = $request->get('phone')[$i];
          $data->title =  $request->session()->get('title', $request->title[$i]);
          $data->message= $request->session()->get('message', $request->message[$i]);
        $data->save();

        $key1=config('app.sms_key');
        $response=Http::withHeaders([
            'x-api-key'=>$key1
        ])->post('https://api.mista.io/sms',[
            'to'=>'25'.$request->get('phone')[$i],
            'from'=>'E-Notifier',
            'unicode'=>'0',
            'sms'=>$request->session()->get('title', $request->title),
            'action'=>'send-sms'
        ]);

        //destroy sessions
        $request->session()->forget('title');
        $request->session()->forget('message');
    }
        Alert::toast('message migrated successfully', 'success');
        return redirect()->route('admin.admindashboard');
}
public function  notification(){

     $data1=annaunciment::all();
     return View('dashboard.user.home',compact('data1'));

}

public function CreateUser(){
    $data=sectoradmin::orderByDesc('id')->get();
    $count=$data->count();
    return view('forestadminM.UserProfile.citisenrequstForm',compact('data','count'));
}
//delete sector user  information
public function deletesectorUser($id) {
    sectoradmin::find($id)->delete();
    Alert::toast('user deleted successfully', 'info');
    return redirect()->back();
}
public function showSector($id) {
    $data=sectoradmin::find($id);
    return view('forestadminM.UserProfile.updateSectorUser',compact('data'));
}
public function updateSector(Request $request){
    $validator=Validator::make($request->all(),[
        'name'=>'required|string|min:3|max:20',
       'phone'=>'required|string|min:10|max:10',
       'province'=>'required|string|min:3|max:20',
       'district'=>'required|string|min:3|max:20',
       'sector'=>'required|string|min:3|max:20',
       'picture'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
       ])->validate();
   $data=sectoradmin::find($request->id);
   $data->update($request->all());
   Alert::toast('User information  updated successfully', 'success');
   return redirect()->route('admin.sector.CreateUser');
}
}



