<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\citisen;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CitizenController extends Controller
{
  public function index()
  {
  }
  public function storeCitizen(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'cit_nationality' => 'required|regex:/^[a-zA-Z\s]*$/|min:5|max:300',
      'nid' => 'required|digits:16',
      'fname' => 'required|string|min:2|max:30',
      'lname' => 'required|string|min:3|max:30',
      'phone' => 'required|digits:10',
      'forest_sector' => 'required',

    ]);
    if($validator->fails())
    {
        Alert::toast('Validation Error Exists', 'info');
    }
    $AlertType = 'success';

    if (DB::table('citisens')->where('user_id', Auth::user()->id)->exists()) {
      $AlertType = 'danger';
      Alert::toast('Citizen Information Exists', 'info');
      return redirect()->route('home');
      // return response()->json([
      //   'msg' => 'Exists'
      // ]);
    } else {
      $data = citisen::create([
        'cit_nationality' => $request->cit_nationality,
        'cit_nid' => $request->nid,
        'cit_fname' => $request->fname,
        'cit_lname' => $request->lname,
        'cit_province' => $request->forest_province,
        'cit_district' => $request->forest_district,
        'cit_sector' => $request->forest_sector,
        'cit_cell' =>$request->forest_cell,
        'cit_village' =>$request->forest_village,
        'cit_phone' => $request->phone,
        'user_id' => Auth::user()->id,
      ]);

      if ($data) {
          Alert::toast('Profile update successfully', 'success');
          return redirect()->route('user.home');
        }
     else{
        Alert::toast('Profile update fails', 'danger');
        return redirect()->back();
      }
    }
  }
  //all citizens
  public function citizens(){
    $data=citisen::all();
    return view('dashboard.admin.allCitizenReport',compact('data'));
  }
  public function deleteCitizen($id)
  {
    if(!DB::table('forests')->where('citizen_id',$id)->exists())
    {

        $data=citisen::find($id)->delete();

        Alert::toast('Citizen deleted successfully', 'success');
        return  redirect()->back();
    }
    Alert::toast('Please Delete forest first!', 'warning');
    return  redirect()->back();
  }
  public function updateInfo()
  {

    return view('dashboard.admin.updateCitizen');


  }


}
