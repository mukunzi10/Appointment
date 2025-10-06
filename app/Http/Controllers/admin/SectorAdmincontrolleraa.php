<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\Models\sectoradmin;
use App\Models\citisen;
use Illuminate\Support\Facades\DB;
use App\Models\forest;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\payment;

class SectorAdmincontrolleraa extends Controller
{
    public function index()
    {
        if(DB::table('sectoradmins')
        ->where('id',Auth::guard('sector')->user()->id)
        ->where('active_status','0')->exists())
        {
           alert::toast('Dear/Sir'.' '.Auth::user()->name.' '.'You have to change password first?','warning');
              return redirect()-> route('sector.change_password');
        }
        $data=sectoradmin::where(['password'=>Auth::guard('sector')->user()->password,
        'active_status'=>1
        ]);
        if(!$data)
        {
            return view('sectorAdmin.changePassword');
        }
        else{
            $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','failed')
        ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
        ->orderByDesc('payments.id')
        ->get();
        $data1=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','successful')
        ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
        ->orderByDesc('payments.id')
        ->get();
        $count=citisen::where('cit_sector',Auth::guard('sector')->user()->sector)->count();
        $paymentFailled=$data->count();
        //$count=citisen::count();
        $countForest=forest::where('forest_sector',Auth::guard('sector')->user()->sector)->count();
        $pymentdone=$data1->count();

        $amount=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','successful')
        ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
        ->orderByDesc('payments.id')
        ->sum('amount');
        $phone=DB::table('citisens')->get();
        return view('sectorAdmin.dashboard',compact('data1','data','count','countForest','phone','pymentdone','paymentFailled','amount'));
        }

        return view('sectorAdmin.dashboard');
        }
//all  sector citizen  has  forest
public function sectorCitizen(){

    $data=DB::table('citisens')
    ->join('forests', 'forests.citizen_id','citisens.id')
    ->where('forests.forest_sector',Auth::guard('sector')->user()->sector)
    ->orderByDesc('citisens.id')->get();
return view('sectorAdmin.citizenWithForest',compact('data'));


}



    public function changeInfo()
    {
        return view('sectorAdmin.hello');

    }

    /**********Return respond request view
     * *******************8
     */
    public function respondRequests()
    {
        $forestRegistrationRequests = DB::table('forests')
            ->join('citisens', 'citisens.id', 'forests.citizen_id')
            ->select('citisens.*', 'forests.id AS forest_id', 'forests.*')
            ->where('forests.status', 0)->get();
        return view('dashboard.admin.respondRequests')->with('data', $forestRegistrationRequests);
    }

    /*****************Get full details on selected forest request
     * *********************************************8
     */
    public function forestRequestDetails($id)
    {
        $forestDetails = DB::table('forests')
            ->join('citisens', 'citisens.id', 'forests.citizen_id')
            ->select('citisens.*', 'forests.id AS forest_id', 'forests.*')
            ->where('forests.id', $id)->get();
        return view('dashboard.admin.forestRequestDetails')->with('forestDetails', $forestDetails);
    }
    public function confirmForestRegistrationRequest(Request $request, $id)
    {
        $forestRegistrationRequests = DB::table('forests')
            ->join('citisens', 'citisens.id', 'forests.citizen_id')
            ->select('citisens.*', 'forests.id AS forest_id', 'forests.*')
            ->where('forests.status', 0)->get();

        $status = $request->status;
        $forest = forest::where('id', $id)->update([
            'status' => $status,
        ]);

        if ($forest) {
            return view('dashboard.admin.respondRequests')->with([
                'success' => 'The response successfully sent',
                'data' => $forestRegistrationRequests
            ]);
        } else {
            return view('dashboard.admin.respondRequests')->with([
                'fail' => 'Error occured,try again',
                'data' => $forestRegistrationRequests
            ]);
        }
        return $id;
    }
}
