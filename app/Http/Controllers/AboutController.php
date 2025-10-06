<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\aboutus;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Auth;

class AboutController extends Controller
{
    //
    public function index(){
        return view('dashboard.admin.indexannauncement');
    }
    public function store(Request $request){
        // $validator=Validator::make($request->all(),[
        //     'title'=>'required|min:12|max:100',
        //     'description'=>'required|min:12|max:500',
        //     'image'=>'required|image|mimes:jpg,png,jpeg|max:1024',
        // ])->validate();

        if ($image = $request->file('picture')) {
            $destinationPath = 'image/';
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move($destinationPath, $profileImage);
            $data=aboutus::create([
                'title' =>$request->title,
                'description'=>$request->description,
                'image'=>$profileImage
            ]);
            Alert::toast('Profile update successfully', 'success');
            return redirect()->back();
        }


    }
    public function show(){
        $data=aboutus::all();
        return redirect('/',compact('data'));
    }

    //map
    public function map(){
        return view('map');
    }
}
