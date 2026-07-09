@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Pharma 2 /</span> AHU 102</h4>
                    <div class="position-relative">
                        <img src="{{ asset('assets/img/line2/ahu102-desktop.svg') }}" alt="User"
                            class="img-fluid card card-bg-image" />
                        <div class="position-absolute text-wrap" style="top: 57%;left: 10.3%; width: 5rem; font-size: 1.2rem">
                            <b class="text-dark text-center" id="MD1024">100</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 63.5%;left: 10%; width: 5rem; font-size: 1.1rem">
                            <b class="text-dark text-center" id="ckiri">53.7</b>
                        </div>
                        <div class="position-absolute text-wrap " style="top: 69%; left: 10%; width: 5rem; font-size: 1.1rem">
                            <b class="text-dark text-center" id="rkiri">53.7</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 62.5%;left: 86.5%; width: 5rem;  ">
                            <b class="text-white text-center" id="pa">53.7</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 68%;left: 88%; width: 9rem;    ">
                            <b class="text-white text-center" id="ckanan">53.7</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 73.5%;left: 88%; width: 7rem;  ">
                            <b class="text-white text-center" id="rkanan">53.7</b>
                        </div>
                    </div>
                    <br>
                </div>
            </div>
        </div>
    </div>
    @vite('resources/js/app.js')
    <script type="text/javascript">
        $('#pa').text('null')
        $('#MD1024').text('null')
        $('#ckanan').text('null')
        $('#ckiri').text('null')
        $('#rkanan').text('null')
        $('#rkiri').text('null')

        $(document).ready(function () {
          window.Echo.channel('AirHandlingUnitL2').listen('.ahu102', (e) => {
            $('#pa').text(e.Pressure);
            $('#ckanan').text(e["Suhu_di_Kanan"]);
            $('#ckiri').text(e["Suhu_di_Kiri"]);
            $('#rkanan').text(e["Kelembapan_di_Kanan"]);
            $('#rkiri').text(e["Kelembapan_di_Kiri"]);
          })
        })
    </script>
@endsection
