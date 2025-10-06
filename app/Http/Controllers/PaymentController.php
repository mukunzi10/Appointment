<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;
use App\Models\payment;
use App\Models\citisen;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;
use Barryvdh\DomPDF\PDF as DomPDF;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
class PaymentController extends Controller
{

    public function return_view()
    {
        return view('dashboard.user.paymentConfirmation');
    }

    public function completePayment(Request $request)
    {
        $money=3000;
        $data = [
            "tx_ref" => rand(),
            "amount" => $money, //$request->amount,
            "currency" => 'RWF', //$request->currency,
            "redirect_url" => route('confirmation'),
            'customer' => [
                'email' => 'karekezigustave@gmail.com', //$request->email,
                 'phonenumber' => $request->phone_no,
                'name' => $request->first_name . $request->last_name
            ],
        ];
        $url = "https://api.flutterwave.com/v3/payments";
        $headers = [
            'Content-Type: application/json',
            'Authorization: FLWSECK_TEST-56ba8d3737cbb12edc94e8bd8b31ce61-X' //Secret key of your account

        ];

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 200);
        curl_setopt($curl, CURLOPT_TIMEOUT, 200);
        $response_body = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $result = json_decode($response_body, true);
        if ($err) {
            // throw new \Exception($err);
            return view('dashboard.user.internetConnectionError');
        }

        if (isset($result['status']) && $result['status'] == 'success') {
            if (isset($result['data']['link']) && $result['data']['link'] != ' ') {
                $urlredirect = "";
                return Redirect::to($result['data']['link']);
            }
        }

        throw new \Exception('Your transaction could not processed.');
    }

    public function callback(Request $request)
    {
        $validation = Validator::make($request->all(), [
            "forest_id" => "required|numeric",
            "tx_ref" => "required",
            "status" => "required",
            "transaction_id" => "required"
        ]);
       $money=3000;
        if ($validation->fails()) {
            return response()->json(["errors" => $validation->errors()->all()], 500);
        }

        $data = payment::create([
            'amount' => $money,
            'status' => $request->status,
            'transaction_id' => $request->transaction_id,
            'tx_ref' => $request->tx_ref,
            'forest_id' => $request->forest_id
        ]);

        if ($data && $request->status != "failed") {
            return response()->json([
                'data' => 1,
                'contents' => 1,
            ]);
        } else {

            return response()->json([
                'data' => 0,
                'contents'=>0,
            ]);
        }
    }

    /**********************************************************
     * This returns the view that holds a pdf document to be printed,
     * and sometimes retrieves the neccessary data
     */
    public function documents()
    {
        $last_paid_document =  DB::table('payments')->latest('id')->first();
        $user=citisen::where('id',Auth::user()->id)->get();
            $key1=config('app.sms_key');
                $response=Http::withHeaders([
                    'x-api-key'=>$key1
                ])->post('https://api.mista.io/sms',[
                    'to'=>'25'.$user[0]->cit_phone,
                    'from'=>'E-Notifier',
                    'unicode'=>'0',
                    'sms'=>'Dear'.''.$user[0]->cit_lname.' '.'your Have paid:'.$last_paid_document->amount.' to for forest  permission.Thank you!',
                    'action'=>'send-sms'
                ]);
        $last_paid_document =  DB::table('payments')->latest('id')->first();

        $allRelatedcontents = DB::table('payments')
        ->join('forests', 'forests.id', 'payments.forest_id')
        ->join('citisens', 'citisens.id', 'forests.citizen_id')
        ->where('payments.id', 1)
        ->get();
        return view('dashboard.user.finalDocument')->with([
            'contents' => $allRelatedcontents,
            'data' => '1'
        ]);

    }

    // Exporting document after generation of it
    public function exportPdf()
    {
        $pdf = DomPDF::loadView('finalDocument'); // <--- load your view into theDOM wrapper;
        $path = public_path('pdf_docs/'); // <--- folder to store the pdf documents into the server;
        $fileName =  time() . '.' . 'pdf'; // <--giving the random filename,
        $pdf->save($path . '/' . $fileName);
        $generated_pdf_link = url('pdf_docs/' . $fileName);
        return response()->json($generated_pdf_link);
    }
}
