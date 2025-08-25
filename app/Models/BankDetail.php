<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankDetail extends Model
{
    protected $table = 'bank_details';
    public $timestamps = false;
    protected $fillable = [
        'beneficiary_id ',
        'installer_id',
        'user_type',
        'bank_name',
        'branch_address',
        'bank_account_no',
        'account_seeded_to_aadhar',
        'ifsc_code',
        'micr_code',
    ];

    public static function getById($userId,$user_type)
    {
        if($user_type=='installer')
        $query = self::where('installer_id',$userId);
        elseif($user_type=='beneficiary')
        $query = self::where('beneficiary_id',$userId);
        return $query->first();
    }

}
