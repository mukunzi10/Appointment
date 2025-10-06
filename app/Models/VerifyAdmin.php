<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifyAdmin extends Model
{
    
    use HasFactory;
    protected $table='verify_admins';
    protected $fillabe=['admin_id','token'];
    public function admin(){
        return $this->BelongsTo(admin::class);
    }
}
