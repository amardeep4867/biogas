<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Installerbeneficiarylog extends Model
{
    
    public $table="installer_beneficiary_logs";
    public $timestamps = false;
    protected $fillable = ['installer_id','application_id','beneficiary_id','status','reviews','created_date'];

	
}

