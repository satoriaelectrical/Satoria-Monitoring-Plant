@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Pharma 2 /</span> Autoclave A</h4>
                    <div style="position: relative; z-index: -2;" class="bg-danger">
                        {{-- gambar kiri --}}
                        <div class="position-absolute text-wrap" id="valve-V16"
                            style="top: 31%; left: 8%; width: 10rem; font-size: 270%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V3"
                            style="top: 36%; left: 36.5%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V4"
                            style="top: 46%; left: 33.5%; width: 10rem; font-size: 270%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V17_1"
                            style="top: 47%; left: 21.5%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V15_1"
                            style="top: 53.5%; left: 15%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V8"
                            style="top: 53.5%; left: 32.5%; width: 10rem; font-size: 350%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V15"
                            style="top: 68.5%; left: 15%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V6"
                            style="top: 68.5%; left: 30%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V17"
                            style="top: 79%; left: 19%; width: 10rem; font-size: 450%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V7"
                            style="top: 79.5%; left: 29%; width: 10rem; font-size: 250%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        {{-- gambar tengah --}}
                        <div class="position-absolute text-wrap" id="valve-V5"
                            style="top: 79.5%; left: 44%; width: 10rem; font-size: 250%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V14"
                            style="top: 86.5%; left: 43.5%; width: 10rem; font-size: 250%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        {{-- gambar kanan --}}
                        <div class="position-absolute text-wrap" id="valve-V9"
                            style="top: 31.5%; left: 82%; width: 10rem; font-size: 300%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V1"
                            style="top: 40%; left: 85%; width: 10rem; font-size: 300%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V2"
                            style="top: 47%; left: 85%; width: 10rem; font-size: 250%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V12"
                            style="top: 50%; left: 81%; width: 10rem; font-size: 250%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V10_1"
                            style="top: 64.5%; left: 94%; width: 10rem; font-size: 400%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V10"
                            style="top: 71.5%; left: 93%; width: 10rem; font-size: 270%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <div class="position-absolute text-wrap" id="valve-V11"
                            style="top: 83%; left: 95%; width: 10rem; font-size: 300%; z-index: -1;">
                            <b class="badge badge-center rounded-pill bg-success "
                                style="position: absolute; top: 0; left: 0; transform: translate(-50%, -50%);"> </b>
                        </div>
                        <img src="{{ asset('assets/img/line2/autoclave-desktop.png') }}" alt="User" class="img-fluid"
                            style="position: relative; display: block; max-width: 100%; height: auto;" />

                    </div>
                </div>
                <div class="col-md-2 col-lg-2 col-xl-2 col-xxl-2 mb-2">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2">Water System Control Panel</h5>
                                <small class="text-muted">
                                    <div id="bottleCounterChart"></div> Autoclave
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center"></div>
                            <div class="row">
                                <div class="col">
                                    <div class="d-flex justify-content-between flex-wrap">
                                        <div class="d-flex flex-column align-items-center  p-1">
                                            <div class="mb-2 text-center p-1 rounded " id="WL">Water level</div>
                                            <div class="mb-2 text-center p-1 rounded " id="SFDC">Sensor Front Door
                                                Contact</div>
                                            <div class="mb-2 text-center p-1 rounded " id="SBDC">Sensor Back Door
                                                Contact</div>
                                            <div class="mb-2 text-center p-1 rounded " id="FDCF">Front door cart
                                                forward button</div>
                                            <div class="mb-2 text-center p-1 rounded " id="OFDM">Open Front Door
                                                motor</div>
                                            <div class="mb-2 text-center p-1 rounded " id="CFDM">Close Front Door
                                                motor</div>
                                            <div class="mb-2 text-center p-1 rounded " id="OBDM">Open Back Door motor
                                            </div>
                                            <div class="mb-2 text-center p-1 rounded " id="CBDM">Close Back Door
                                                motor</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-lg-12 order-1 mb-2 col-xl-12 col-xxl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h5 m-0 ">Steam Sterilizer Schematic</h1>
                            <span id="dateCounter"></span>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="row">
                                    <label class="col-md-12  h6">Temp</label>
                                    <div class="col">
                                        <div class="d-flex justify-content-between flex-wrap">
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2 ">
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
                                                    id="temp_TI">N/A</span>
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
                                <div class="row">
                                    <label class="col-12 h6">Process <div id="idName"></div></label>
                                    <div class="col">
                                        <div class="d-flex justify-content-around flex-wrap">
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proses_prepare">
                                                    Prepare</div>

                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_f">Filling
                                                </div>
                                                <span class="text-muted " id="timer_filling">0 Sec.</span>
                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_h">Heating
                                                </div>
                                                <span class="text-muted" id="timer_heating">0 Sec.</span>
                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_s">
                                                    Sterilize</div>
                                                <span class="text-muted" id="timer_sterilize">0 Sec.</span>
                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_c">Cooling
                                                </div>
                                                <span class="text-muted" id="timer_cooling">0 Sec.</span>
                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_d">Drain
                                                </div>
                                                <span class="text-muted" id="timer_drain">0 Sec.</span>
                                            </div>
                                            <div class="d-flex flex-column align-items-center flex-fill mb-2">
                                                <div class="badge bg-info text-white rounded p-2" id="proccess_e">End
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
                            <div id="adop">Alarm Door Overpressure</div>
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
                        $('#' + valve).show();
                    } else {
                        $('#' + valve).hide();
                    }
                }

                function setProses(timer, proses) {
                    // console.log(timer, status)
                    rounded = Math.round(proses)
                    $('#' + timer).text(rounded + ' Sec.');
                }

                function setBackgroundWSCP(item, status) {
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

                function setBackgroundProses(item, status) {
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
                        $('#idName').text(e['idName'])
                        $('#temp_T1').text(e['temp-t1'] / 10 + '°C');
                        $('#temp_T2').text(e['temp-t2'] / 10 + '°C');
                        $('#temp_T3').text(e['temp-t3'] / 10 + '°C');
                        $('#temp_T4').text(e['temp-t4'] / 10 + '°C');
                        $('#temp_T5').text(e['temp-t5'] / 10 + '°C');
                        $('#temp_T6').text(e['temp-t6'] / 10 + '°C');
                        $('#temp_TH').text(e['temp-th'] / 10 + '°C');
                        $('#temp_TI').text(e['temp-tm'] / 10 + '°C');
                        $('#temp_TL').text(e['temp-tl'] / 10 + '°C');
                        $('#temp_Presure').text(e['pressure'] + ' KPa');

                        setProses("timer_heating", e['proccess-ht']);
                        setProses("timer_sterilize", e['proccess-st']);
                        setProses("timer_cooling", e['proccess-ct']);
                        setProses("timer_drain", e['proccess-dt']);
                        setProses("timer_filling", e['proccess-ft']);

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
                        setValve('valve-V16', e['v16']);
                        setValve('valve-V3', e['v3']);
                        setValve('valve-V4', e['v4']);
                        setValve('valve-V15', v15);
                        setValve('valve-V15_1', v15);
                        setValve('valve-V8', e['v8']);
                        setValve('valve-V6', e['v6']);
                        setValve('valve-V7', e['v7']);
                        setValve('valve-V5', e['v5']);
                        setValve('valve-V14', e['v14']);
                        setValve('valve-V9', e['v9']);
                        setValve('valve-V1', e['v1']);
                        setValve('valve-V2', e['v2']);
                        setValve('valve-V12', e['v12']);
                        setValve('valve-V10', v10);
                        setValve('valve-V10_1', v10);
                        setValve('valve-V11', e['v11']);
                        setValve('valve-V17', v17);
                        setValve('valve-V17_1', v17);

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
                // console.log(window.Echo)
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
