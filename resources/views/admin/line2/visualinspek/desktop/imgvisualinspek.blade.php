@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                    <div class="position-relative">
                        <img src="{{ asset('assets/img/line2/inspect-desktop.svg') }}" alt="User"
                            class="img-fluid card card-bg-image" />
                        <div class="position-absolute text-wrap" style="top: 16.5%;left: 14%; width: 10rem; font-size:160%">
                            <b class="text-dark text-center" id="bottleCounter">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 78.5%;left: 54%; width: 5rem;">
                            <b class="text-dark text-center" id="bottleCounterA">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 78.5%;left: 68%; width: 5rem;">
                            <b class="text-dark text-center" id="bottleCounterB">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap text-center" style="top: 78.5%;left: 23.5%; width: 5rem">
                            <b class="text-dark text-center" id="dateCounter">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap text-center" style="top: 78.5%;left: 38.5%; width: 5rem">
                            <b class="text-dark text-center" id="speedCounter">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap text-center" style="top: 11%;left: 75%; width: 9rem">
                            <b class="text-dark text-center" id="bottleCounterReject">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap text-center" style="top: 87%;left: 83.5%; width: 7rem">
                            <b class="text-dark text-center" id="bottleCounterTotal">N/A</b>
                        </div>
                    </div>
                    <br>
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between">
                            <h6 class="mb-0 text-primary">Speed Conveyor</h6>
                            <small class="text-muted float-end">Satoria Aneka</small>
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                <!-- List items -->
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Conveyor A
                                    <span id="speedbottlea" class="badge bg-info">N/A</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Conveyor B
                                    <span id="speedbottleb" class="badge bg-info rounded-pill">N/A</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Line Chart 1 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Speed Conveyor A/jam</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart1"></div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Line Chart 3 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Speed Conveyor B/jam</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart3"></div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Line Chart 6 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Speed Conveyor ATV Before/Jam</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart6"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Line Charts for Daily Data -->
                <div class="row">
                    <!-- Line Chart 2 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Qty Botol Perday Conveyor A</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart2"></div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Line Chart 4 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Qty Botol Perday Conveyor B</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart4"></div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Line Chart 5 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Qty Botol Perday Data Jam 06</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart5"></div>
                            </div>
                        </div>
                    </div>
                
                    <!-- Line Chart 7 -->
                    <div class="col-12 mb-4"> <!-- Menambahkan mb-4 -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Qty Conveyor ATV Before/Day</h5>
                            </div>
                            <div class="card-body">
                                <div id="lineChart7"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    @include('admin.line2.visualinspek.script')

@endsection
