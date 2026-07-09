<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Report</title>
    <!-- Import Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Import ApexCharts dan jQuery -->
    <script src="{{asset('assets/vendor/libs/jquery/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
    <script src="{{asset('assets/js/jquery.PrintArea.min.js')}}"></script> <!-- Menggunaka
    n PrintArea -->
</head>

<body>
<div class="container my-4 p-4 bg-white rounded shadow-sm" id="printableArea">
    <h1 class="text-center">DATA REPORT</h1>

    <!-- Data Statistics -->
    <h2 class="section-title bg-info text-white text-center py-2 rounded">Data Statistics</h2>
    <table class="table table-bordered">
        <tr>
            <td class="text-center" colspan="4">{{$config['date'] ?? \Carbon\Carbon::now()}}</td>
        </tr>
        <tr>
            <td>Mesin No.</td>
            <td colspan="3">{{$config['mesin'] ?? 'AutoClave'}}</td>
        </tr>
        <tr>
            <td>Batch Note</td>
            <td colspan="3">{{$config['Batch'] ?? 'A2A2S2X333'}}</td>
        </tr>
        <tr>
            <td>Sterilizer Temp(°C)</td>
            <td>121</td>
            <td>Sterilizer Time(°C)</td>
            <td>{{$config['ds']['time'] ?? '900'}}</td>
        </tr>
        <tr>
            <td>Stard Time</td>
            <td>{{$config['ds']['start'] ?? '22:00:40'}}</td>
            <td>End Time</td>
            <td>{{$config['ds']['end'] ?? '00:50:20'}}</td>
        </tr>
    </table>

    <!-- Sterilization Phase Statistics -->
    <h2 class="section-title bg-info text-white text-center py-2 rounded">Sterilization Phase Statistics</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th></th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['sps']['table'] as $table)
                <tr>
                    @foreach($table as $row)
                        <td>{{$row}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else
            <tr>
                <td>Max</td>
                <td>117.2</td>
                <td>116.8</td>
                <td>117.3</td>
                <td>116.8</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
            <tr>
                <td>Min</td>
                <td>117.2</td>
                <td>116.8</td>
                <td>117.3</td>
                <td>116.8</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
            <tr>
                <td>Avg</td>
                <td>117.2</td>
                <td>116.8</td>
                <td>117.3</td>
                <td>116.8</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        <tr>
            <td>StartTime</td>
            <td colspan="10" class="text-center">{{$config['sps']['start'] ?? '13:20:00'}}</td>
        </tr>
        <tr>
            <td>EndTime</td>
            <td colspan="10" class="text-center">{{$config['sps']['end'] ?? '13:20:00'}}</td>
        </tr>
        </tbody>
    </table>

    <!-- History Curve -->
    <h3 class="text-center">History Curve</h3>
    <div id="chartDiv" class="history-curve">
        <div id="chart"></div>
    </div>
    <div id="chartImgDiv" class="history-curve">
        <img id="chartImage" alt="Chart Image" class="img-fluid"/>
    </div>

    <!-- Phase Data -->
    <h2 class="section-title bg-info text-white text-center py-2">Phase Suhu Data</h2>

    <!-- Filling -->
    <h2 class="section-title bg-info text-white text-center py-2">Filling</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Time</th>
                <th>Time</th>
                <th>Temp1 (°C)</th>
                <th>Temp2 (°C)</th>
                <th>Temp3 (°C)</th>
                <th>Temp4 (°C)</th>
                <th>Temp5 (°C)</th>
                <th>Temp6 (°C)</th>
                <th>TempH (°C)</th>
                <th>TempM (°C)</th>
                <th>TempL (°C)</th>
                <th>P (KPa)</th>
            </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['filling'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Heating -->
    <h2 class="section-title bg-info text-white text-center py-2">Heating</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['heating'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Sterilization -->
    <h2 class="section-title bg-info text-white text-center py-2">Sterilization</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['sterilization'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Cooling -->
    <h2 class="section-title bg-info text-white text-center py-2">Cooling</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['cooling'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Drain -->
    <h2 class="section-title bg-info text-white text-center py-2">Drain</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['drain'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- End -->
    <h2 class="section-title bg-info text-white text-center py-2">End</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>Temp1 (°C)</th>
            <th>Temp2 (°C)</th>
            <th>Temp3 (°C)</th>
            <th>Temp4 (°C)</th>
            <th>Temp5 (°C)</th>
            <th>Temp6 (°C)</th>
            <th>TempH (°C)</th>
            <th>TempM (°C)</th>
            <th>TempL (°C)</th>
            <th>P (KPa)</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['pd']['end'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td>20:08:46</td>
                <td>47.7</td>
                <td>47.0</td>
                <td>48.2</td>
                <td>49.4</td>
                <td>47.2</td>
                <td>48.9</td>
                <td>117.2</td>
                <td>116.9</td>
                <td>116.9</td>
                <td>120</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Phase Data -->
    <h2 class="section-title bg-info text-white text-center py-2">Phase Valve</h2>

    <!-- Filling -->
    <h2 class="section-title bg-info text-white text-center py-2">Filling</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['filling'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Heating -->
    <h2 class="section-title bg-info text-white text-center py-2">Heating</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['heating'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Sterilization -->
    <h2 class="section-title bg-info text-white text-center py-2">Sterilization</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['sterilization'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Cooling -->
    <h2 class="section-title bg-info text-white text-center py-2">Cooling</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['cooling'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Drain -->
    <h2 class="section-title bg-info text-white text-center py-2">Drain</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['drain'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- End -->
    <h2 class="section-title bg-info text-white text-center py-2">End</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Time</th>
            <th>V1</th>
            <th>V2</th>
            <th>V3</th>
            <th>V4</th>
            <th>V5</th>
            <th>V6</th>
            <th>V7</th>
            <th>V8</th>
            <th>V9</th>
            <th>V10</th>
            <th>V11</th>
            <th>V12</th>
            <th>V14</th>
            <th>V15</th>
            <th>V16</th>
            <th>V17</th>
        </tr>
        </thead>
        <tbody>
        @if($config ?? false)
            @foreach($config['va']['end'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td class="text-center {{$col == 1 ? 'bg-success' : ($col == false ? 'bg-warning' : '')}}">{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else

            <tr>
                <td colspan="17">No Data</td>
            </tr>
        @endif
        </tbody>
    </table>

    <!-- Alarm report -->
    <h2 class="section-title bg-info text-white text-center py-2">Alarm Report</h2>
    <table class="table table-bordered">
        <thead class="thead-light">
        <tr>
            <th>Last Update</th>
            <th>Message</th>
        </tr>
        </thead>
        <tbody>
        @if($config['alarm'] ?? false)
            @foreach($config['alarm'] as $row)
                <tr>
                    @foreach($row as $col)
                        <td>{{$col}}</td>
                    @endforeach
                </tr>
            @endforeach
        @else
            <tr>
                <td>--</td>
                <td>--</td>
            </tr>
        @endif
        </tbody>
    </table>

</div>

<div class="text-center my-4">
    <button id="printButton" class="btn btn-primary">Print Report</button>
</div>


<!-- Import Bootstrap JS (Optional for interactivity) -->
<script src="{{asset('assets/vendor/libs/jquery/jquery-3.7.1.min.js')}}"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="{{asset('assets/js/jquery.PrintArea.min.js')}}"></script>

<script>
    $(document).ready(function () {
        // Membuat Multiple Line Chart dengan ApexCharts
        var options = {
            chart: {
                type: 'line',
                height: 350
            },
            series: [
                {
                    name: "T1",
                    data: @json($config['chart']['t1'])
                },
                {
                    name: "T2",
                    data: @json($config['chart']['t2'])
                },
                {
                    name: "T3",
                    data: @json($config['chart']['t3'])
                },
                {
                    name: "T4",
                    data: @json($config['chart']['t4'])
                },
                {
                    name: "T5",
                    data: @json($config['chart']['t5'])
                },
                {
                    name: "T6",
                    data: @json($config['chart']['t6'])
                },
                {
                    name: "TH",
                    data: @json($config['chart']['th'])
                },
                {
                    name: "TM",
                    data: @json($config['chart']['tm'])
                },
                {
                    name: "TL",
                    data: @json($config['chart']['tl'])
                },
                {
                    name: "Pressure",
                    data: @json($config['chart']['ps'])
                },
            ],
            xaxis: {
                categories: @json($config['chart']['time']),
                title: {
                    text: 'Time'
                }
            },
            yaxis: {
                title: {
                    text: 'Temperature (°C)'
                },
                max: 300,
                min: -80
            },
            stroke: {
                curve: 'smooth'
            },
            title: {
                text: 'Sterilization Temperature Over Time',
                align: 'center'
            },
            colors: [
                '#FF5733',
                '#FF5733',
                '#33FF57',
                '#5b3a04',
                '#ffdf10',
                '#ff00a6',
                '#bdff98',
                '#ffaeae',
                '#3355ff',
                '#000000'
            ],
            annotations: {
                xaxis: [
                    {
                        x: "{{$config['sps']["start"]}}",
                        borderColor: '#775DD0',
                        label: {
                            borderColor: '#775DD0',
                            style: {
                                color: '#fff',
                                background: '#775DD0'
                            },
                            text: 'Sterilization'
                        }
                    },{
                        x: "{{$config['sps']["end"]}}",
                        borderColor: '#775DD0',
                        label: {
                            borderColor: '#775DD0',
                            style: {
                                color: '#fff',
                                background: '#775DD0'
                            },
                            text: 'Sterilization'
                        }
                    }
                ]
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render().then(() => {
            setTimeout(() => {
                chart.dataURI().then((uri) => {
                    $('#chartImage').attr('src', uri.imgURI);
                    $('#chartDiv').hide()
                });
            }, 5000); // 1 second delay to ensure the chart is fully rendered
        });

        // Menggunakan printArea dengan jQuery
        $('#printButton').on('click', function () {
            var mode = 'iframe'; // Mode cetak menggunakan iframe
            var close = mode == "popup";
            var options = {
                mode: mode,
                popClose: close,
                extraCss: 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css' // Link to Bootstrap CSS
            };
            $('#printableArea').printArea(options);
        });
    })
</script>
</body>

</html>
