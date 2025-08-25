<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
     public $table="feedback";
     public $timestamps = false;
     protected $fillable = [
        'name',
        'contact_no',
        'email',
        'type',
        'message',
        'create_by',
        'created_date',
    ];
}
