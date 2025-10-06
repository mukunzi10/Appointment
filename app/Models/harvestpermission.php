<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class harvestpermission extends Model
{
    use HasFactory;
    protected $guarded =[];

    public function getpermission(){
        return $this->belongsTo(citisen::class);
    }
    public function horvestp(){
        return $this->belongsTo(App\Models\forest::class);
    }
    public function payment(){
        return $this->hasOne(App\Models\payment::class);
    }

}
