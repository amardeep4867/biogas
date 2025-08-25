<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiaStateMapping extends Model
{
    public $table="sia_state_mapping";
    public $timestamps = false;
    protected $fillable = [
                  'id',
                  'sia_id',
                  'state_id',
    ];
}
