<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class forest extends Model
{
    use HasFactory;
    protected $guarded=[];


public function fores(){
    return $this->belongsTo(citisen::class);
}
public function horvestp(){
    return $this->hasOne(App\Models\harvestpermission::class);
}
}
