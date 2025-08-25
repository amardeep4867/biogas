<style type="text/css">
        .certificate_text {}

        @media screen and (min-device-width: 1024px) and (max-device-width: 1400px) {
            .certificate_img {
                height: 85vh;
            }
        }
    </style>
<div class="container" style="position: relative;margin-top: 25px;">
        <img class="certificate_img" src="<?php echo e(asset('public/images/certificate2.jpg')); ?>" width="100%">
        <div class="certificate_text" style="position: absolute; top: 100px; left: 140px; right: 140px;">
            <div style="text-align: center;">
                <img src="<?php echo e(asset('public/images/biogas_logo.png')); ?>" style="height: 70px; margin-bottom: 20px;">
            </div>
    <H2 style="text-align:center; padding-bottom: 15px;"><span
                    style="font-size: 40px; color: #b58c2e; line-height: 45px;"><strong>Completion Certificate
                        of
                        Biogas
                        Plant</strong></span> <br> <span style="font-size: 25px;line-height: 25px;color: #4a4a4a;">(for
                    biogas
                    plant 1 to 25 M3) Under
                    the
                    Biogas Programme</span></H2>
       <p>This is to certify that <b><?php echo e($details->sia_name); ?></b> has set up a Biogas Plant of …….. cubic metre/day) bearing the Serial No..……….with captured GPS Coordinates (<b><?php echo e($details->plant_lat); ?></b> latitude and <b><?php echo e($details->plant_long); ?></b> longitudes) during the FY <b><?php echo e(date('Y',strtotime($details->created_at))); ?></b>.. with sanitary toilet attached/not attached ………………….and……………………….manure………………pits….. has been commissioned in all respect for the Biogas Beneficiary Name Shri/Smt.……<b><?php echo e($details->name); ?></b>……… Panchayat………<b><?php echo e($details->panchayat); ?></b>…….Ward No……<b><?php echo e($details->ward); ?></b>……… House No…<b><?php echo e($details->house_no); ?></b>….Village…<b><?php echo e($details->village); ?></b>.. Post………<b><?php echo e($details->post); ?></b>………..Block………<b><?php echo e($details->block); ?></b>……Taluk…………District………<b><?php echo e($details->district); ?></b>…..State…..…<b><?php echo e($details->state); ?></b>…….(with GPS Coordinates <b><?php echo e($details->plant_lat); ?></b>….latitude and…<b><?php echo e($details->plant_long); ?></b>.. longitudes).  This plant has been constructed under the supervision of (SNA NAME: <?php echo e($details->sia_name); ?> Desination: SNA) and the plant has been commissioned to the full satisfaction of the above mentioned beneficiary. </p> 
<p></p>
<p>We all undersigned certify that the biogas plant is working satisfactorily from the date………… and the CFA/Grant/loan for this plant was received in the year 20…… through …………..(full name and address of the PIA).  The Biogas Plants constructed is of Fixed Dome/Floating Gas holder/Bag Type Flexi Model of the approved models of MNRE named as …………………………………………………….. Model.   The subsidy amount claimed for the biogas plant is Rs…………………………….. will be paid to the actual beneficiary upon acceptance of this C.C. following the DBT route.</p>
<p>
<p>Date of Commissioning of Biogas Plant:      ….     Date of issuing completion certificate of Plant:</p>


<p>Signature/TI of the                       <p>  Signature of the                                     Signature of the concerned 
Actual biogas Plant Owner </p>      < PIA/TKW/RET/ BM                         Officer of the PIA/                               
                                                                                                      BDTC etc authorized to sign
                                                                                                      the C.C.   With official seal                                                                          
Signature of Two witnesses
1) (Neighbours of the beneficiary)                                            Counter Signature with Official seal of the Higher Level Officer of the PIA
                                                                                                 /BDTC etc as applicable
2) (Gram Panchayat member/Sarpanch)

</p> 
</div>     
</div>
    
<?php /**PATH /home/biogas/resources/views/backend/state-implementing-agency/pdf/completionFormPDF.blade.php ENDPATH**/ ?>