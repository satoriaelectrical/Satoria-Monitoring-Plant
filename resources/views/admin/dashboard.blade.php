@extends('layouts.app')

@section('container')
    {{-- pharma 1 --}}
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-12 mb-4 order-0">
                    <div class="mb-3 col-12 mb-0">
                        <div class="alert alert-info">
                            <h6 class="alert-heading fw-bold mb-1">Pengaturan Ulang dan Pengunduhan Data Harian!!</h6>
                            <ol>
                                <li>
                                    <p class="mb-0">Pemulaian atau reset data dari jam 6 pagi #mas Andi putra</p>
                                </li>
                                <li>
                                    <p class="mb-0">Data di simpan selama 28 hari</p>
                                </li>
                                <li>
                                    <p class="mb-0">Pemulaian download data di hitung dari waktu 6 pagi</p>
                                </li>
                                <li>
                                    <p class="mb-0">Setiap jam 05.59 PLC wajib di reset Manual atau sebelum jam 06.00 </p>
                                </li>
                                <li>
                                    <p class="mb-0">Mesin wajib di hentikan sebelum 05.59 dan di jalankan lagi setelah 06.02</p>
                                </li>
                                <li>
                                    <p class="mb-0">Tombol reset wajib di tahan kurang lebih 5 detik atau sampai perhitungan reset bertambah</p>
                                </li>
                            </ol>
                        </div>
                    </div>
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-12">
                                <div class="card-body">
                                    <!-- Text alignment -->
                                    <div class="card-header d-flex  justify-content-between">
                                        <h3 class="mb-0 text-primary ">Pharma 1</h3>
                                        <small class="text-muted float-end">Satoria Aneka</small>
                                    </div>
                                    <!-- Text alignment -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Autoclave</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Blowing</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Filling</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Visual Inspek</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span id="line1VisualinspekMCH" class="badge"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span id="line1VisualinspekCount"
                                                                class="badge bg-success"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span id="line1VisualinspekReset"
                                                                class="badge bg-danger rounded-pill"></span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                                            <h5 class="py-1 my-1">Packaging</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ Text alignment -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- /pharma 1 --}}


    {{-- pharma 2 --}}
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-12 mb-4 order-0">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-12">
                                <div class="card-body">
                                    <!-- Text alignment -->
                                    <div class="card-header d-flex  justify-content-between">
                                        <h3 class="mb-0 text-primary ">Pharma 2</h3>
                                        <small class="text-muted float-end">Satoria Aneka</small>
                                    </div>
                                    <!-- Text alignment -->
                                    <div class="row mb-3">
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Autoclave A</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span id="atva_active" class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Proses
                                                            <span id="atva_stage" class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Waktu
                                                            <span id="atva_time" class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Autoclave B</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span id="atvb_active" class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Proses
                                                            <span id="atvb_stage" class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Waktu
                                                            <span id="atvb_time" class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Blowing</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Filling</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Visual Inspek</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info" id="line3_VI_mach"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success" id="line3_VI_data"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill" id="line3_VI_reset"></span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Packaging</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Air Handling Unit 102</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Suhu
                                                            <span class="badge bg-info" id="ckanan102"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Kelembaban
                                                            <span class="badge bg-info" id="rkanan102"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Data
                                                            <span class="badge bg-danger rounded-pill" id="">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-lg-3 col-xl-3 col-xxl-3">
                                            <h5 class="py-1 my-1">Air Handling Unit 103</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Suhu
                                                            <span class="badge bg-info" id="ckanan103"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Kelembaban
                                                            <span class="badge bg-info" id="rkanan103"></span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Data
                                                            <span class="badge bg-danger rounded-pill" id="">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ Text alignment -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- /Pharma 2 --}}


    {{-- pharma 3 --}}
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-lg-12 mb-4 order-0">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-sm-12">
                                <div class="card-body">
                                    <!-- Text alignment -->
                                    <div class="card-header d-flex  justify-content-between">
                                        <h3 class="mb-0 text-primary ">Pharma 3</h3>
                                        <small class="text-muted float-end">Satoria Aneka</small>
                                    </div>
                                    <!-- Text alignment -->
                                    <div class="row mb-3">
                                        <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4">
                                            <h5 class="py-1 my-1">BFS</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4">
                                            <h5 class="py-1 my-1">Autoclave</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-lg-4 col-xl-4 col-xxl-4">
                                            <h5 class="py-1 my-1">Packaging</h5>
                                            <div class="card mb-3 shadow-sm">
                                                <div class="card-body">
                                                    <ul class="list-group">
                                                        <!-- List items -->
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Mesin
                                                            <span class="badge bg-info">NULL</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Count Data
                                                            <span class="badge bg-success">N/A</span>
                                                        </li>
                                                        <li
                                                            class="list-group-item d-flex justify-content-between align-items-center">
                                                            Total Reset
                                                            <span class="badge bg-danger rounded-pill">N/A</span>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/ Text alignment -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- /pharma 3 --}}
    @vite('resources/js/app.js')
    <script type="text/javascript">
        $(document).ready(function() {
            function fetchData() {
                $.ajax({
                    url: "{{ route('data-dashboard-get') }}",
                    type: 'GET',
                    datatype: 'json',
                    success: function(response) {
                        $('#line3_VI_data').text(response.line2.visualinspek.count !== null ?
                            response.line2.visualinspek.count : 'N/A');
                        $('#line3_VI_reset').text(response.line2.visualinspek.reset !== null ?
                            response.line2.visualinspek.reset : 'N/A');
                        $('#line3_VI_mach').text(response.line2.visualinspek.status !== null ?
                            response.line2.visualinspek.status === 1 ? 'active' : 'inactive' : 'N/A'
                        );
                        if (response.line2.visualinspek.status !== null) {
                            $('#line3_VI_mach').removeClass('bg-black');
                            if (response.line2.visualinspek.status === 1) {
                                $('#line3_VI_mach').removeClass('bg-secondary').addClass(
                                    'bg-info').text('active');
                            } else {
                                $('#line3_VI_mach').removeClass('bg-info').addClass(
                                    'bg-secondary').text('inactive');
                            }
                        } else {
                            $('#line3_VI_mach').removeClass(['bg-success', 'bg-danger'])
                                .addClass('bg-black').text('PLC tidak terdeteksi');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error: ' + status + error);
                    }
                })
            }

            function setActive(atv, id) {
                let idclass = $('#' + id)
                if (atv === true) {
                    idclass.removeClass('bg-gray')
                    idclass.addClass('bg-info')
                    idclass.text('Active')
                } else {
                    idclass.removeClass('bg-info')
                    idclass.addClass('bg-gray')
                    idclass.text('Inactive')
                }
            }

            window.Echo.channel('autoclaveBC')
                .listen('.autoclavea', (e) => {
                    // console.log(e)
                    setActive(e.active, 'atva_active')
                    $('#atva_stage').text(e.last_stage ? e.last_stage : 'prepare');
                    switch (e.last_stage) {
                        case 'filling':
                            $('#atva_time').text(Math.round(e['proccess-ft']));
                            break;
                        case 'heating':
                            $('#atva_time').text(Math.round(e['proccess-ht']));
                            break;
                        case 'sterilization':
                            $('#atva_time').text(Math.round(e['proccess-st']));
                            break;
                        case 'drain':
                            $('#atva_time').text(Math.round(e['proccess-dt']));
                            break;
                        case 'cooling':
                            $('#atva_time').text(Math.round(e['proccess-ct']));
                            break;
                        default:
                            $('#atva_time').text('0');
                            break;
                    }
                })
                .listen('.autoclaveb', (e) => {
                    setActive(e.active, 'atvb_active');
                    $('#atvb_stage').text(e.last_stage ? e.last_stage : 'prepare');
                    switch (e.last_stage) {
                        case 'filling':
                            $('#atvb_time').text(Math.round(e['proccess-ft']));
                            break;
                        case 'heating':
                            $('#atvb_time').text(Math.round(e['proccess-ht']));
                            break;
                        case 'sterilization':
                            $('#atvb_time').text(Math.round(e['proccess-st']));
                            break;
                        case 'cooling':
                            $('#atvb_time').text(Math.round(e['proccess-ct']));
                            break;
                        case 'drain':
                            $('#atvb_time').text(Math.round(e['proccess-dt']));
                            break;
                        default:
                            $('#atvb_time').text('0');
                            break;
                    }
                });

            window.Echo.channel('AirHandlingUnitL2')
                .listen('.ahu102', (e) => {
                    $('#ckanan102').text(e["Suhu_di_Kanan"] + '°C');
                    $('#rkanan102').text(e["Kelembapan_di_Kanan"] + '%');
                }).listen('.ahu103', (e) => {
                $('#ckanan103').text(e["Suhu_di_Kanan"] + '°C');
                $('#rkanan103').text(e["Kelembapan_di_Kanan"] + '%');
            });

            setInterval(fetchData, 1000)
        })
    </script>
@endsection
