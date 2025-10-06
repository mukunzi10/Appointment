<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\forest;

class generateDocument extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:document';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates the document required to harvest the forest automatically';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $todaysDate  = date('Y-m-d');
        $lastHarvestingDate = DB::table('forests')
            ->join('citisens', 'citisens.id', 'forests.citizen_id')
            ->select('citisens.*', 'forests.*', 'forests.id as forestId')
            ->where('forests.harvestingStatus', 0)
            ->get();
        foreach ($lastHarvestingDate as $data) {
            $lastHarvevest = $data->forest_last_harvested_date;
            $forestId = $data->forestId;
            $forestOwnerFirstNames = $data->cit_fname;
            $forestOwnerLastNames = $data->cit_lname;

            $forestOwnerFullNames = $forestOwnerFirstNames . ' ' . $forestOwnerLastNames;

            $diffencence = abs(strtotime($todaysDate) - strtotime($lastHarvevest));
            $years = floor($diffencence / (365 * 60 * 60 * 24));
            $months = floor(($diffencence - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));

            if ($years >=1 ) {
                $generateDocument = forest::where('id', $forestId)->update([
                    'harvestingStatus' => 1,
                ]);
                if ($generateDocument) {
                    $key1=config('app.sms_key');

                    $key1=config('app.sms_key');

                        $response=Http::withHeaders([
                            'x-api-key'=>$key1
                        ])->post('https://api.mista.io/sms',[
                            'to'=>'25'.$data->cit_phone,
                            'from'=>'Holy',
                            'unicode'=>'0',
                            'sms'=>'Dear '.$forestOwnerFullNames.' you are required to harvest your forest. Thank you for your cooperation',
                            'action'=>'send-sms'
                        ]);

                    info('Document for ' . $forestOwnerFullNames . ' successfully generated');
                } else {
                    info('Error occured while generating documents');
                }
            } else {
                info('Document for ' .$years. $forestOwnerFullNames . ' still pending');
            }
        }


        return 0;
    }
}
