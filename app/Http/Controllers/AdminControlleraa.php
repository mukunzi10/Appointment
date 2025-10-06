<?php

namespace App\Http\Controllers;

use App\Models\forest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\annaunciment;
use App\Models\citisen;


class AdminControlleraa extends Controller
{
    /***************************
     * Return admin dashboard
     */
    public function index()
    {
        $notifications= annaunciment::orderBy('id', 'desc')->get();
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
        $paymentFailled=$data->count();
        $count=citisen::count();
        $countForest=forest::count();
        $pymentdone=$data1->count();
        $phone=DB::table('citisens')->get();
        return view('dashboard.admin.dashboard',compact('notifications','data1','data','count','countForest','phone','pymentdone','paymentFailled'));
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

          return  redirect()->route('admin.Aproved');
        } else {
            return view('dashboard.admin.respondRequests')->with([
                'fail' => 'Error occured,try again',
                'data' => $forestRegistrationRequests
            ]);
        }
        return $id;
    }

    public function provedsectorInfo(){


    }
}
