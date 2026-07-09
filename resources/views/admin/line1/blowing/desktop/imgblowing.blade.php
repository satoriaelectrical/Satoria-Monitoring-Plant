@extends('layouts.app')

@section('container')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-12 col-lg-10 col-xl-10 col-xxl-9 mb-4">
                <div class="position-relative">

                    <img src="{{ asset('assets/img/line1/blowing-desktop.svg') }}" alt="User" class="img-fluid card card-bg-image" />
                    <div class="position-absolute text-wrap" style="top: 21.5%;left: 13.5%; width: 5rem; font-size:120%">
                        <b class="text-dark text-center" id="bottleCounter">99999 Bottle</h1>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 38%;left: 12.5%; width: 5rem">
                        <b class="text-dark text-center" id="dateCounter"></b>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 53%;left: 12.5%; width: 5rem; font-size:120%">
                        <b class="text-dark text-center" id="speedCounter">99999 Bottle/Hrs</b>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 70%;left:12.5%; width: 5rem; font-size:120%">
                        <b class="text-dark text-center" id="bottleCounterReject">99999 Bottle</b>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 86%;left:12.5%; width: 5rem; font-size:120%">
                        <b class="text-dark text-center" id="bottleCounterTotal">99999 Bottle</b>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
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
    function allData(){
        setDate()
    }
    setInterval(allData,1000)
    })

</script>
@endsection
