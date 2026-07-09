@extends('layouts.app')

@section('container')
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-md-6 col-lg-4 col-xl-4 col-xxl-3 mb-4">
                <div class="position-relative">
  
                    <img src="{{ asset('assets/img/line1/blowing2-mobile.svg') }}" alt="User" class="img-fluid card card-bg-image" />
                    <div class="position-absolute text-wrap text-center" style="top: 29%;left: 3.5%; width: 9rem">
                        <small class="text-dark  text-center" id="speedCounter">99999 Bottle/Hrs</small>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 45.5%;left: 3.5%; width: 9rem">
                        <small class="text-dark  text-center" id="bottleCounterReject">99999 Bottle</small>
                    </div>
                    <div class="position-absolute text-wrap text-center" style="top: 67%;left: 11%; width: 5rem">
                        <b class="text-dark  text-center" id="bottleCounterTotal">99999 Bottle</b>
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
