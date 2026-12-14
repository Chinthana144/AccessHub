<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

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

        // dd($print_data);

        $pdf = Pdf::loadView('pdf.rptCodePrint', compact('print_data'));

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("Code_Print_PDF.pdf");
    }//generate pdf
}//code print controller
