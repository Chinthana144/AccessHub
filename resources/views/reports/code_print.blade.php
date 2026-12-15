@extends('layouts.layout')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5>Code Print Generator</h5>
        </div>
        <div class="card-body">

            

            <div class="card">
                <div class="card-header">
                    <h5>Generate PDF uploading excel sheet</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('codePrint.upload') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Camp Name in label</label>
                                <input type="text" name="camp_name" id="camp_name" class="form-control mb-2">
                            </div>
                            <div class="col-md-4">
                                <label for="">Pckage Name</label>
                                <input type="text" name="package_name" id="package_name" class="form-control mb-2">
                            </div>
                            <div class="col-md-4">
                                <label for="">Upload Excel</label>
                                <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" class="form-control mb-2" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mb-2">Generate PDF</button>
                    </form>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Generate PDF using CSV data</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('codePrint.generate') }}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <label for="">Camp Name in label</label>
                                <input type="text" name="camp_name" id="camp_name" class="form-control mb-2">
                            </div>
                            <div class="col-md-4">
                                <label for="">Pckage Name</label>
                                <input type="text" name="package_name" id="package_name" class="form-control mb-2">
                            </div>
                        </div>
                        
                        <label for="">Codes CSV (12345/123)</label>
                        <textarea name="txt_codes" id="txt_codes" cols="30" rows="5" class="form-control mb-2"></textarea>

                        <button type="submit" class="btn btn-primary ">Generate PDF</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection