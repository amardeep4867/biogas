<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectorStateMapping extends Model
{
     public $table="inspector_state_mapping";
    public $timestamps = false;
    protected $fillable = [
                  'id',
                  'inspector_id',
                  'state_id',
    ];
}
