<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class sectorBackController extends Controller
{
    //
    //index
    public function index()
    {
        return view('sectorAdmin.dashboard');
    }
    public function getPendigSector()
{

    $AlertType = 'success';
    $data=DB::table('forests')
    ->join('citisens', 'citisens.id','forests.citizen_id')
    ->where('forests.status',0)
    ->where('forests.forest_sector','Gatsibo')->get();
    Alert::toast('Those are  panding cities', 'info');
     return view('dashboard.admin.getpanding',compact('data'));
 
}
    public  function indexAction1(){

        $data=DB::table('forests')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('forests.status',1)->get();
        $AlertType = 'success';
        Alert::toast('Those are  Aproved cities', 'success');
        return view('dashboard.admin.provedForest',compact('data'));
    }
    public function getpaymentsDoneSector(){
        $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','successful')
        ->orderByDesc('payments.id')
        ->get();
        return view('dashboard.admin.paymentSuccessReport',compact('data'));
    }
    public function getpaymentsFailsSector(){
        $data=DB::table('payments')
        ->join('forests', 'forests.id','payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.status','failed')
        ->orderByDesc('payments.id')
        ->get();
        return view('dashboard.admin.failuredPayment',compact('data'));
    }
}
