<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class citisen extends Model
{
    use HasFactory;
    protected $guarded =[];
    public function forest()
    { 
      return $this->hasMany(App\Models\forest::class, 'user_id');
    }
    public function citize(){
        return $this->belongsTo(App\Models\User::class);
    }
    public function fores(){
      return $this->hasMany(forest::class,'citizen_id');
  }
  public function getpermission(){
    return $this->hasMany(harvestpermission::class,'citizen_id');
  
}

}
