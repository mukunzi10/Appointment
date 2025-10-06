<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\citisen;
use App\Models\forest;
 use RealRashid\SweetAlert\Facades\Alert;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewForestController extends Controller
{
    public function index()
    {
        $data = citisen::all()->where('user_id', Auth::user()->id);
        return view('forestadminM.forestRegistration', compact('data'));
    }

    public function store(Request $request)
    {
        $AlertType = 'success';
        $validator = Validator::make($request->all(), [
            'forest_owner' => 'required',
            'upi_no' => 'required|string',
            'forest_length' => 'required|string|min:3|max:6',
            // 'forest_province'=>'required',
            // 'forest_district'=>'required',
            // 'forest_sector'=>'required',
            // 'forest_cell'=>'required',
            // 'forest_village'=>'required',
            'forest_planted_date' => 'required|date',
            'previous_harvested_date' => 'required|date',
            'sector_document' => 'required|mimes:pdf|max:2048',
            'forest_upi_image' => 'required|mimes:docx,pdf,png,jpg,jpeg|max:2048',
        ]);
        if($validator->fails()){
            alert::toast('Dear/Sir'.' '.Auth::user()->name.' '.'you have validate Error?','info', 'danger');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($UPIimage = $request->file('forest_upi_image')) {
            $destinationPath = 'image/';
            $UPI = date('YmdHis') . "." . $UPIimage->getClientOriginalExtension();
            $UPIimage->move($destinationPath, $UPI);
        }

        if ($sectorDocument = $request->file('sector_document')) {
            $destinationPath = 'sectorDoc/';
            $sector_doc = date('YmdHis') . "." . $sectorDocument->getClientOriginalExtension();
            $sectorDocument->move($destinationPath, $sector_doc);
        }
        // Storing Sector decument section

        $data = forest::create([
            'forest_upi' => $request->upi_no,
            'forest_area' => $request->forest_length,
            'forest_planted_date' => $request->forest_planted_date,
            'forest_last_harvested_date' => $request->previous_harvested_date,
            'forest_province' => $request->farest_province,
            'forest_district' =>$request->forest_district,
            'forest_sector' => $request->forest_sector,
            'forest_cell' => $request->forest_cell,
            'forest_village' => $request->forest_village,
            'forest_owner_category' => $request->forest_owner,
            'forest_upi_image' => $UPI,
            'file' => $sector_doc,
            'citizen_id' => Auth::user()->id
            // 'dhhddhdd'=>9
            // 'status' => 0
        ]);

        if ($data) {

    Alert::toast('Your forest registration request has been received!' , 'success');
            return redirect()->route('user.home');
        } else {
Alert::toast('Your migration has   been failed.please try again!','warning');
return redirect()->back()->with('fail', 'Registration fails');
        }
    }
    public function confirmForestRegistrationRequest($id)
    {
        $data = forest::where('id', $id)->update([
            'status' => 1,
        ]);
        if ($data) {
            return redirect()->back()->with('success', 'Response sent successfully');
        } else {
            return redirect()->back()->with('fail', 'Response sending falis');
        }
    }

    // Removing forest
    public function destroy(Request $request)
    {
        $data = forest::where('id', $request->forest_id)->delete();
        if ($data) {
            return response()->json([
                'data' => 1,
            ]);
        }
        return response()->json([
            'data' => 0
        ]);
    }
    // Get information for updates
    public function informationUpdate(Request $request)
    {
        $forest = forest::where('id', $request->forest_id)->get();
        if ($forest) {
            return response()->json([
                'data' => $forest,
                'status' => 1,
                'id'=>$request->forest_id
            ]);
        }
        return response()->json([
            'status' => 0
        ]);
    }
}
