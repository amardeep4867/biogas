<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBiogasPlantInformation extends Model
{
    public $table="small_biogas_plant_information";
    public $timestamps = false;
    protected $fillable = [
                  'application_id',
                  'user_id',
                  'suitable_plant',
                  'suitable_plant_size',
                  'user_service_cards',
                  'contact_details',
    ];
}
