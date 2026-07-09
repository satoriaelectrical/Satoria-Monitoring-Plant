@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-6 col-lg-4 col-xl-4 col-xxl-3 mb-4">
                    <h4 class="fw-bold  mb-4"><span class="text-muted fw-light">Pharma 2 /</span> Autoclave A</h4>
                    <!-- Bordered Table -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Valve</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger "></i> <strong>V1 Door Gasket
                                                    Release</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v1">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V2 Door Gasket
                                                    Seal</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v2">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V3 Big Steam Inlet
                                                    Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v3">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V4 Small Steam
                                                    Inlet Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v4">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V5 Steam
                                                    Trap</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v5">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V6 Big Cooling
                                                    Water Inlet Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v6">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V7 Small Input
                                                    Water Cooling Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v7">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V8 Return Water
                                                    Cooling Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v8">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V9 Compressed Air
                                                    In Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v9">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V10 Pure Water In
                                                    Valve Always ON</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v10">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V11 Water Discharge
                                                    Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v11">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V12 Compressed Air
                                                    Out Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v12">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V14 Steam
                                                    Condensate Out Valve</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v14">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V15 Main Cooling
                                                    Water In and Out</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v15">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V16 Colling water
                                                    pump</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v16">Active</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <i class="fab fa-angular fa-lg text-danger"></i> <strong>V17 Main chiller
                                                    water in and out</strong>
                                            </td>
                                            <td><span class="badge bg-label-success me-1" id="valve-v17">Active</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--/ Bordered Table -->

                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 order-0 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0 text-white">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2">Water System Control Panel</h5>
                                <small class="text-light">
                                    <div id="bottleCounterChart"></div> Autoclave
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row d-flex flex-wrap">
                                <small class="text-center rounded alert-danger mb-2 p-2 " id="WL">Water level</small>
                                <div class="mb-2 col-6 col-sm-4 p-1 ">
                                    <small class="rounded alert-danger mb-2 p-2 " id="SFDC">Front Door Contact</small>
                                </div>
                                <div class="mb-2 col-6 col-sm-4 p-1">
                                    <small class="rounded alert-danger mb-2 p-2 " id="SBDC">Back Door Contact</small>
                                </div>
                                <small class="text-center rounded alert-danger mb-2 p-2 " id="FDCF">Front door cart forward button</small>
                                <div class="mb-3 col-6 col-sm-4 p-1">
                                    <small class="rounded alert-danger mb-2 p-2 " id="OFDM">Open Front Door
                                        mtr</small>
                                </div>
                                <div class="mb-3 col-6 col-sm-4 p-1">
                                    <small class="rounded alert-danger mb-2 p-2 " id="OBDM">Open Back Door
                                        mtr</small>
                                    </div>
                                    <div class="mb-3 col-6 col-sm-4 p-1">
                                    <small class="rounded alert-danger mb-2 p-2 " id="CFDM">Close Front Door
                                        mtr</small>
                                </div>
                                <div class="mb-3 col-6 col-sm-4 p-1">
                                    <small class="rounded alert-danger mb-2 p-2 " id="CBDM">Close Back Door
                                        mtr</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-10 col-lg-12 order-1 mb-2 col-xl-12 col-xxl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h1 class="h5 m-0 ">Steam Sterilizer Schematic</h1>
                                <span id="dateCounter"></span>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="row mb-2">
                                        <label class="col-12 h6">Temp</label>
                                        <div class="col">
                                            <div class="d-flex justify-content-between flex-wrap  p-2">
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T1</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T1">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T2</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T2">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T3</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T3">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T4</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T4">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T5</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T5">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">T6</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_T6">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">TH</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_TH">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">TM</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_TM">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">TL</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_TL">N/A</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <label class="form-label">Presure</label>
                                                    <span class="badge bg-info text-white rounded p-2"
                                                        id="temp_Presure">N/A</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="divider text-start divider-dashed">
                                        <div class="divider-text"></div>
                                    </div>
                                    <div class="row mb-2">
                                        <label class="col-12 h6">Process <div id="idName"></div></label>
                                        <div class="col">
                                            <div class="d-flex justify-content-around flex-wrap">
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proses_prepare">Prepare</div>

                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_f">Filling</div>
                                                    <span class="text-muted " id="timer_filling">0 Sec.</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_h">Heating</div>
                                                    <span class="text-muted" id="timer_heating">0 Sec.</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_s">Sterilize</div>
                                                    <span class="text-muted" id="timer_sterilize">0 Sec.</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_c">Cooling</div>
                                                    <span class="text-muted" id="timer_cooling">0 Sec.</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_d">Drain</div>
                                                    <span class="text-muted" id="timer_drain">0 Sec.</span>
                                                </div>
                                                <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                    <div class="badge bg-info text-white rounded p-2" id="proccess_e">End</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- polite --}}
        <!-- Toast Container -->
        <div aria-live="polite" aria-atomic="true" class="position-relative">
            <div class="toast-container position-fixed bottom-50 start-50 translate-middle-x p-3">
                <!-- Error Toast -->
                <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                    aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <div id="adop" >Alarm Door Overpressure</div>
                            <div id="adcc" >Alarm Door Can't Closed</div>
                            <div id="ansd" >Alarm Not Sealed Door</div>
                            <div id="asotld1235" >Alarm Sterilization over temperature lebih dari 123.5 C</div>
                            <div id="asltdd121" >Alarm Sterilization low temperature dibawah dari 121 C</div>
                            <div id="aodth" >Alarm Open door temperature hight</div>
                            <div id="aep" >Alarm Excessive pressure</div>
                            <div id="apb" >Alarm Pressure Broken</div>
                            <div id="aepf" >Alarm Electricity Power Fault</div>
                            <div id="acwpob" >Alarm Circulation Water Pump Overload Broken</div>
                            <div id="ahtol" >Alarm Heating Time Over Limit</div>
                            <div id="actol" >Alarm Cooling Time Over Limit</div>
                            <div id="asotld124" >Alarm Sterilization over temperature lebih dari 124 C</div>
                            <div id="asltdd121c" >Alarm Sterilization low temperature dibawah dari 121 C</div>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                    </div>
                </div>
            </div>
        </div>
        @vite('resources/js/app.js')

        <script type="text/javascript">
            $(document).ready(function() {
                var toast = new bootstrap.Toast($('#errorToast'));

                function triggerAlarm(alarmID){
                    $('#errorToast .toast-body #' + alarmID ).show();
                    toast.show();
                }
                function setValve(valve, status) {
                    // console.log(valve, status)
                    if (status) {
                        $('#' + valve).removeClass('text-white');
                        $('#' + valve).addClass('bg-label-success');
                        $('#' + valve).removeClass('bg-label-danger');
                        $('#' + valve).addClass('text-dark');
                        $('#' + valve).text('Active');
                    } else {
                        $('#' + valve).removeClass('bg-label-success');
                        $('#' + valve).removeClass('text-dark');
                        $('#' + valve).addClass('bg-label-danger');
                        $('#' + valve).addClass('text-white');
                        $('#' + valve).text('Inactive');
                    }
                }

                function setProses(timer, proses) {
                    // console.log(timer, status)
                    rounded = Math.round(proses)
                    $('#' + timer).text(rounded + ' Sec.');
                }

                function setBackgroundWSCP(item,status) {
                    if (status) {
                        $('#' + item).removeClass('text-white');
                        $('#' + item).addClass('bg-success');
                        $('#' + item).removeClass('bg-danger');
                        $('#' + item).addClass('text-dark');
                    } else {
                        $('#' + item).removeClass('bg-success');
                        $('#' + item).removeClass('text-dark');
                        $('#' + item).addClass('bg-danger');
                        $('#' + item).addClass('text-white');
                    }
                }

                function setBackgroundProses(item,status) {
                    if (status) {
                        $('#' + item).removeClass('text-white');
                        $('#' + item).removeClass('bg-info');
                        $('#' + item).addClass('bg-success');
                        $('#' + item).addClass('text-dark');
                    } else {
                        $('#' + item).removeClass('bg-success');
                        $('#' + item).removeClass('text-dark');
                        $('#' + item).addClass('bg-info');
                        $('#' + item).addClass('text-white');
                    }
                }

                window.Echo.channel('autoclaveBC')
                    .listen('.autoclavea', (e) => {
                        // console.log(e)
                        $('#temp_T1').text(e['temp-t1'] / 10 + '°C');
                        $('#temp_T2').text(e['temp-t2'] / 10 + '°C');
                        $('#temp_T3').text(e['temp-t3'] / 10 + '°C');
                        $('#temp_T4').text(e['temp-t4'] / 10 + '°C');
                        $('#temp_T5').text(e['temp-t5'] / 10 + '°C');
                        $('#temp_T6').text(e['temp-t6'] / 10 + '°C');
                        $('#temp_TH').text(e['temp-th'] / 10 + '°C');
                        $('#temp_TM').text(e['temp-tm'] / 10 + '°C');
                        $('#temp_TL').text(e['temp-tl'] / 10 + '°C');
                        $('#temp_Presure').text(e['pressure']+ ' KPa');

                        setProses("timer_heating", e['proccess-ht']);
                        setProses("timer_sterilize", e['proccess-st']);
                        setProses("timer_cooling", e['proccess-ct']);
                        setProses("timer_drain", e['proccess-dt']);
                        setProses("timer_filling", e['proccess-ft']);

                        $('#idName').text(e['idName'])
                        var alarmIds = ['actol', 'acwpob', 'adcc', 'adop', 'aep', 'aepf', 'ahtol', 'ansd', 'aodth', 'apb', 'asltdd121', 'asltdd121c', 'asotld1235', 'asotld124'];

                        alarmIds.forEach(function (alarmID) {
                            if(!e[alarmID]){
                                $('#errorToast .toast-body #' + alarmID ).hide();
                            }
                            if (e[alarmID]) {
                                triggerAlarm(alarmID);
                            }
                        });

                        v15 = e['v15']
                        v10 = e['v10']
                        v17 = e['v17']
                        setValve('valve-v16', e['v16']);
                        setValve('valve-v3', e['v3']);
                        setValve('valve-v4', e['v4']);
                        setValve('valve-v15', v15);
                        setValve('valve-v15_1',v15 );
                        setValve('valve-v8', e['v8']);
                        setValve('valve-v6', e['v6']);
                        setValve('valve-v7', e['v7']);
                        setValve('valve-v5', e['v5']);
                        setValve('valve-v14', e['v14']);
                        setValve('valve-v9', e['v9']);
                        setValve('valve-v1', e['v1']);
                        setValve('valve-v2', e['v2']);
                        setValve('valve-v12', e['v12']);
                        setValve('valve-v10', v10);
                        setValve('valve-v10_1', v10);
                        setValve('valve-v11', e['v11']);
                        setValve('valve-v17', v17);
                        setValve('valve-v17_1', v17);

                        setBackgroundWSCP('WL', e['wl']);
                        setBackgroundWSCP('SFDC', e['fdc']);
                        setBackgroundWSCP('SBDC', e['bdc']);
                        setBackgroundWSCP('FDCF', e['fdcfc']);
                        setBackgroundWSCP('OFDM', e['ofdm']);
                        setBackgroundWSCP('CFDM', e['cfdm']);
                        setBackgroundWSCP('OBDM', e['obdm']);
                        setBackgroundWSCP('CBDM', e['cbdm']);

                        setBackgroundProses('proses_prepare', e['proccess-p']);
                        setBackgroundProses('proccess_f', e['proccess-f']);
                        setBackgroundProses('proccess_h', e['proccess-h']);
                        setBackgroundProses('proccess_s', e['proccess-s']);
                        setBackgroundProses('proccess_c', e['proccess-c']);
                        setBackgroundProses('proccess_d', e['proccess-d']);
                        setBackgroundProses('proccess_e', e['proccess-e']);
                    })
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                function setDate() {
                    // Get the current date and time
                    var date = new Date();

                    // Extract the date components
                    var day = date.getDate();
                    var month = date.getMonth() + 1; // Month is zero-based, so add 1
                    var year = date.getFullYear();

                    // Extract the time components
                    var hours = date.getHours();
                    var minutes = date.getMinutes();
                    var seconds = date.getSeconds();

                    // Pad single digit values with leading zeros
                    day = (day < 10) ? '0' + day : day;
                    month = (month < 10) ? '0' + month : month;
                    hours = (hours < 10) ? '0' + hours : hours;
                    minutes = (minutes < 10) ? '0' + minutes : minutes;
                    seconds = (seconds < 10) ? '0' + seconds : seconds;

                    // Construct the formatted date string
                    var formattedDate = day + ':' + month + ':' + year + ' ' + hours + ':' + minutes + ':' + seconds;

                    // Update the element with id 'dateCounter' with the formatted date string
                    $('#dateCounter').text(formattedDate);
                }

                function allData() {
                    setDate()
                }
                setInterval(allData, 1000)
            })
        </script>
    @endsection
