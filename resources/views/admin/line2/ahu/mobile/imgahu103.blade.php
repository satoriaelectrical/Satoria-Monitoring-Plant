@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Pharma 2 /</span> AHU 102</h4>
                    <div class="position-relative">
                        <img src="{{ asset('assets/img/line2/ahu103-mobile.svg') }}" alt="User"
                            class="img-fluid card card-bg-image" />
                        <div class="position-absolute text-wrap" style="top: 5%;left: 38.5%; width: 5rem; ">
                            <b class="text-dark text-center" id="ckiri">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 9.5%;left: 37.5%; width: 5rem; ">
                            <b class="text-dark text-center" id="rkiri">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 82%;left: 28%; width: 5rem;  ">
                            <b class="text-white text-center" id="ckanan">N/A</b>
                        </div>
                        <div class="position-absolute text-wrap" style="top: 87%;left: 28%; width: 9rem;    ">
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
        $('#MD1024').text('null')
        $('#ckanan').text('null')
        $('#ckiri').text('null')
        $('#rkanan').text('null')
        $('#rkiri').text('null')

        $(document).ready(function () {
            window.Echo.channel('AirHandlingUnitL2').listen('.ahu102', (e) => {
                $('#ckanan').text(e["Suhu_di_Kanan"]);
                $('#ckiri').text(e["Suhu_di_Kiri"]);
                $('#rkanan').text(e["Kelembapan_di_Kanan"]);
                $('#rkiri').text(e["Kelembapan_di_Kiri"]);
            })
        })
    </script>


@endsection
