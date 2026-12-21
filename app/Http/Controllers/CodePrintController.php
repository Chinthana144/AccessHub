<?php

namespace App\Http\Controllers;

use App\Imports\CodesImport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CodePrintController extends Controller
{
    //index
    public function index()
    {
        return view('reports.code_print');
    }//index

    public function generatePDF(Request $request)
    {
        $camp_name = $request->input('camp_name');
        $package_name = $request->input('package_name') ?? "30 Days";
        $txt_codes = $request->input('txt_codes');

        if(empty($camp_name) || empty($txt_codes))
        {
            return redirect()->route('codePrint.index');
        }//empty

        $array_code = explode(',', $txt_codes);

        $print_data = [];

        if(count($array_code) > 0)
        {
            $count = 1;
            foreach($array_code as $code)
            {
                $arr = explode("/", $code);

                $username = $arr[0];
                // $password = $arr[1];
                
                //adding 3 charactors to the password
                $password = str_pad($arr[1], 3, '0', STR_PAD_LEFT);

                $print_data[] = [
                    'count' => $count,
                    'camp_name' => $camp_name,
                    'package_name' => $package_name,
                    'username' => $username,
                    'password' => $password,
                ];

                $count++;
            }//foreach
        }//has codes
        else{
            return redirect()->route('codePrint.index')->with('error', 'No data found in CSV.');
        }

        // dd($print_data);

        $pdf = Pdf::loadView('pdf.rptCodePrint', compact('print_data'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("Code_Print_PDF.pdf");
    }//generate pdf

    public function uploadExcel(Request $request)
    {
        $camp_name = $request->input('camp_name');
        $package_name = $request->input('package_name');
        // Validate uploaded Excel file
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ]);

        $import = new CodesImport;

        Excel::import($import, $request->file('excel_file'));

        // Get imported data
        $codes = $import->rows
            ->map(fn($row) => $row->toArray())
            ->filter(fn($row) => !empty($row['username']))
            ->values()
            ->all();

        $print_data = [];
        $count = 1;

        if(count($codes) > 0)
        {
            foreach($codes as $code)
            {
                $password = str_pad($code['password'], 3, '0', STR_PAD_LEFT);
                $print_data[] = [
                    'count' => $count,
                    'camp_name' => $camp_name,
                    'package_name' => $package_name,
                    'username' => $code['username'],
                    'password' => $password,
                ];
                $count++;
            }//foreach
        }//has data
        else{
            return redirect()->route('codePrint.index')->with('error', 'No data found in excel file.');
        }        
        // dd($print_data);

        $pdf = Pdf::loadView('pdf.rptCodePrint', compact('print_data'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("Code_Print_PDF.pdf");

    }//upload excel
}//code print controller
