<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstallerStateMapping extends Model
{
     public $table="installer_state_mapping";
    public $timestamps = false;
    protected $fillable = [
                  'id',
                  'installer_id',
                  'state_id',
    ];
}
