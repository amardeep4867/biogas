<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dbt extends Model
{
    public $table="dbt";
   public $timestamps = false;
   public static function finalDbtInsertRow($financial_year,$month,$state_code,$district_code,$post_data)
    {

        $checkExistingReport=Dbt::where('financial_year',$financial_year) 
            ->where('month',$month)
            ->where('state_code',$state_code)
            ->where('district_code',$district_code)
            ->where('user_type','final')
            ->first();
        if($checkExistingReport){
               $data = Dbt::find($checkExistingReport->id);
           }else{
            $data = new Dbt();
        }
     $beneficiaries_total_x=isset($checkExistingReport->beneficiaries_total_x)?$checkExistingReport->beneficiaries_total_x+$post_data['beneficiaries_total_x']:$post_data['beneficiaries_total_x'];


      $beneficiaries_state_additional_y=isset($checkExistingReport->beneficiaries_state_additional_y)?$checkExistingReport->beneficiaries_state_additional_y+$post_data['beneficiaries_state_additional_y']:$post_data['beneficiaries_state_additional_y'];

      $beneficiaries_total=isset($checkExistingReport->beneficiaries_total)?$checkExistingReport->beneficiaries_total+$post_data['beneficiaries_total']:$post_data['beneficiaries_total'];

      $beneficiaries_digitised=isset($checkExistingReport->beneficiaries_digitised)?$checkExistingReport->beneficiaries_digitised+$post_data['beneficiaries_digitised']:$post_data['beneficiaries_digitised'];

      $beneficiaries_aadhaar_authenticated=isset($checkExistingReport->beneficiaries_aadhaar_authenticated)?$checkExistingReport->beneficiaries_aadhaar_authenticated+$post_data['beneficiaries_aadhaar_authenticated']:$post_data['beneficiaries_aadhaar_authenticated'];

      $beneficiaries_mobile_seeded=isset($checkExistingReport->beneficiaries_mobile_seeded)?$checkExistingReport->beneficiaries_mobile_seeded+$post_data['beneficiaries_mobile_seeded']:$post_data['beneficiaries_mobile_seeded'];

      $expenditure_inkind_centre=isset($checkExistingReport->expenditure_inkind_centre)?$checkExistingReport->expenditure_inkind_centre+$post_data['expenditure_inkind_centre']:$post_data['expenditure_inkind_centre'];


      $expenditure_inkind_state=isset($checkExistingReport->expenditure_inkind_state)?$checkExistingReport->expenditure_inkind_state+$post_data['expenditure_inkind_state']:$post_data['expenditure_inkind_state'];

      $expenditure_inkind_additional_state_x=isset($checkExistingReport->expenditure_inkind_additional_state_x)?$checkExistingReport->expenditure_inkind_additional_state_x+$post_data['expenditure_inkind_additional_state_x']:$post_data['expenditure_inkind_additional_state_x']
      ;
      $expenditure_inkind_state_y=isset($checkExistingReport->expenditure_inkind_state_y)?$checkExistingReport->expenditure_inkind_state_y+$post_data['expenditure_inkind_state_y']:$post_data['expenditure_inkind_state_y'];



      $expenditure_inkind_total=isset($checkExistingReport->expenditure_inkind_total)?$checkExistingReport->expenditure_inkind_total+$post_data['expenditure_inkind_total']:$post_data['expenditure_inkind_total'];

      $expenditure_inkind_authenticated_centre=isset($checkExistingReport->expenditure_inkind_authenticated_centre)?$checkExistingReport->expenditure_inkind_authenticated_centre+$post_data['expenditure_inkind_authenticated_centre']:$post_data['expenditure_inkind_authenticated_centre'];

      $expenditure_inkind_authenticated_state=isset($checkExistingReport->expenditure_inkind_authenticated_state)?$checkExistingReport->expenditure_inkind_authenticated_state+$post_data['expenditure_inkind_authenticated_state']:$post_data['expenditure_inkind_authenticated_state'];

      $expenditure_inkind_authenticated_additional_state_x=isset($checkExistingReport->expenditure_inkind_authenticated_additional_state_x)?$checkExistingReport->expenditure_inkind_authenticated_additional_state_x+$post_data['expenditure_inkind_authenticated_additional_state_x']:$post_data['expenditure_inkind_authenticated_additional_state_x'];

      $expenditure_inkind_authenticated_state_y=isset($checkExistingReport->expenditure_inkind_authenticated_state_y)?$checkExistingReport->expenditure_inkind_authenticated_state_y+$post_data['expenditure_inkind_authenticated_state_y']:$post_data['expenditure_inkind_authenticated_state_y'];

      $expenditure_inkind_authenticated=isset($checkExistingReport->expenditure_inkind_authenticated)?$checkExistingReport->expenditure_inkind_authenticated+$post_data['expenditure_inkind_authenticated']:$post_data['expenditure_inkind_authenticated'];

      $transaction_inkind_authenticated=isset($checkExistingReport->transaction_inkind_authenticated)?$checkExistingReport->transaction_inkind_authenticated+$post_data['transaction_inkind_authenticated']:$post_data['transaction_inkind_authenticated'];

      $quantity_transferred=isset($checkExistingReport->quantity_transferred)?$checkExistingReport->quantity_transferred+$post_data['quantity_transferred']:$post_data['quantity_transferred'];

            $state_code=$post_data['state_code'];
            $state_name=$post_data['state_name'];
            $district_code=$post_data['district_code'];
            $district_name=$post_data['district_name'];  
            $financial_year=$post_data['financial_year'];
            $month=$post_data['month'];
            $years=explode('-',$financial_year);
            if($month>=4){       
                $year=$years[0];
            }else{
                $year=$years[1];
            }
            $date = date('Y-m-d H:i:s');
            if($month>=4){      
                $date=date('Y')."-0".$month."-05";
            }else{
                $date=$years[1]."-0".$month."-05";                    
            }


      $data->state_code=$state_code;
      $data->state_name=$state_name;
      $data->district_code=$district_code;
      $data->district_name=$district_name;
      $data->financial_year=$financial_year;
      $data->year=$year;
      $data->month=$month;
      $data->month_year=$date;
      $data->beneficiaries_total_x=$beneficiaries_total_x;
      $data->beneficiaries_state_additional_y=$beneficiaries_state_additional_y;
      $data->beneficiaries_total=$beneficiaries_total;
      $data->beneficiaries_digitised=$beneficiaries_digitised;
      $data->beneficiaries_aadhaar_authenticated=$beneficiaries_aadhaar_authenticated;
      $data->beneficiaries_mobile_seeded=$beneficiaries_mobile_seeded;
      $data->expenditure_inkind_centre=$expenditure_inkind_centre;

      $data->expenditure_inkind_state=$expenditure_inkind_state;
      $data->expenditure_inkind_additional_state_x=$expenditure_inkind_additional_state_x;
      $data->expenditure_inkind_state_y=$expenditure_inkind_state_y;


      $data->expenditure_inkind_total=$expenditure_inkind_total;
      $data->expenditure_inkind_authenticated_centre=$expenditure_inkind_authenticated_centre;

      $data->expenditure_inkind_authenticated_state=$expenditure_inkind_authenticated_state;

      $data->expenditure_inkind_authenticated_additional_state_x=$expenditure_inkind_authenticated_additional_state_x;

      $data->expenditure_inkind_authenticated_state_y=$expenditure_inkind_authenticated_state_y;

      $data->expenditure_inkind_authenticated=$expenditure_inkind_authenticated;
      $data->transaction_inkind_authenticated=$transaction_inkind_authenticated;
      $data->quantity_transferred=$quantity_transferred;
      $data->is_data_awaited=$post_data['is_data_awaited'];
      $data->is_submitted = 1;
      $data->submitted_date = date('Y-m-d H:i:s');
      $data->save();
    }
}
