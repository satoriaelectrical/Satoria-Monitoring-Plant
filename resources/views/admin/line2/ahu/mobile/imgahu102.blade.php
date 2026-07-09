@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Pharma 2 /</span> AHU 102</h4>
                    <div class="position-relative">
                        <img src="{{ asset('assets/img/line2/ahu102-mobile.svg') }}" alt="User"
                            class="img-fluid card card-bg-image" />
                        <div class="position-absolute text-wrap" style="top: 4%;left: 37%; width: 5rem; ">
                            <b class="text-dark text-center" id="MD1024">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 8.6%;left: 36%; width: 5rem; ">
                            <b class="text-dark text-center" id="ckiri">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap " style="top: 13%; left: 36%; width: 5rem; ">
                            <b class="text-dark text-center" id="rkiri">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 81%;left: 31.7%; width: 5rem;font-size: 0.8rem;  ">
                            <b class="text-white text-center" id="pa">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 85.5%;left: 32.5%; width: 9rem;    ">
                            <b class="text-white text-center" id="ckanan">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 89.3%;left: 32.5%; width: 7rem;  ">
                            <b class="text-white text-center" id="rkanan">N/A</b>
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
