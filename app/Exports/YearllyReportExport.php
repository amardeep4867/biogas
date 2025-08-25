<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromQuery;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Facades\Excel;

class YearllyReportExport implements FromView,ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $id;
    protected $name;
    use Exportable;

 function __construct($applications,$state_name,$district_name,$year,$sna_name,$total_application) {
        $this->applications = $applications;
        $this->state_name = $state_name;
        $this->district_name = $district_name;
        $this->year = $year;
        $this->sna_name = $sna_name;
        $this->total_application = $total_application;

 }

    public function view(): View
    {
        $applications=$this->applications;
        $state_name=$this->state_name;
        $district_name=$this->district_name;
        $year=$this->year;
        $sna_name=$this->sna_name;
        $total_application=$this->total_application;
        return view('backend.mnre.pdf.yearlyReportPdf', compact('applications','state_name','district_name','year','sna_name','total_application'));

    }
}
