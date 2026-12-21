<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Code Print</title>

    <style>
        *{
            box-sizing: border-box;
            margin: 0;
        }
        body{
            font-family: sans-serif;
            padding: 15px;
        }
        #tbl_codes{
            width: 100%;
            border-collapse: separate;
        }
        .code_card{
            text-align: center;
            border: 1px solid black;
            border-radius: 5px;
        }
        .code_card h5{
            margin: 5px 0;
        }
        .p_code_data{
            margin: 5px 0;
            font-size: 14px;
        }
        .p_package_data{
            margin: 5px 0;
            font-size: 12px;
            /* font-style: italic; */
        }
        .p_date{
            margin-top: 4px;
            margin-left: 5px;
            margin-bottom: 0px; 
            font-size: 12px;
            text-align: left;
        }
        .p_count{
            margin-top: 0px;
            margin-right: 5px;
            font-size: 8px;
            text-align: right;
        }
    </style>
</head>
<body>
    <table id="tbl_codes">
        @foreach (array_chunk($print_data, 5) as $row)
            <tr>
                @foreach ($row as $code)
                    <td>
                        <div class="code_card">
                            <h5>{{ $code['camp_name'] }}</h5>
                            <p class="p_code_data">
                                U: <b>{{ $code['username'] }}</b> <br>
                                P: <b>{{ $code['password'] }}</b>
                            </p>
                            <p class="p_package_data">
                                {{ $code['package_name'] }}
                            </p>
                            <p class="p_date">
                                Date: <br>
                                <span class="p_count">{{ $code['count'] }}</span>
                            </p>
                        </div>
                    </td>
                @endforeach
            </tr>
        @endforeach
    </table>
</body>
</html>