@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-6 col-lg-4 col-xl-4 col-xxl-3 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2">Machine Statistics</h5>
                                <small class="text-muted">
                                    <div id="bottleCounterChart"></div> Total Produced
                                </small>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex flex-column align-items-center gap-1">
                                    <h2 class="mb-2" id="bottleCounterTotalChart"></h2>
                                    <span>Total Passed</span>
                                </div>
                                <div id="orderStatisticsChart"></div>
                            </div>
                            <ul class="p-0 m-0 card overflow-hidden" style="height: 210px;" id="reset-list">
                                <!-- List items -->

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Download Dataseed Card -->
                <div class="col-md-12 col-lg-12 order-1 mb-4 col-xl-12 col-xxl-12">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2 p-2">Download Dataseed</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 col-12 mb-0  mt-2">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading fw-bold mb-1">Sebelum mengisi</h6>
                                    <p class="mb-0">Pastikan Nama File Tidak ada Spasi </p>
                                </div>
                            </div>

                            <form action="{{ route('exportdata') }}" method="post">
                                @csrf
                                <input type="hidden" value="line1_MCHvisualinspect" name="tableName">
                                <div class="row mb-4">
                                    <div class="col-md-12 mb-2">
                                        <label for="namaDatasheet" class="form-label">Nama File</label>
                                        <input class="form-control" type="text" id="namaDatasheet" name="namaDatasheet"
                                            placeholder="Masukan Nama File..." autofocus />
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="startDateSelect" class="form-label">Tanggal Awal</label>
                                        <select class="form-select" id="startDateSelect" name="startDateSelect">
                                            <option selected>Pilih tanggal</option>
                                            <!-- Tambahkan opsi tanggal di sini -->
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="endDateSelect" class="form-label">Tanggal Akhir</label>
                                        <select class="form-select" id="endDateSelect" name="endDateSelect">
                                            <option selected>Pilih tanggal</option>
                                            <!-- Tambahkan opsi tanggal di sini -->
                                        </select>
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <div class="input-group mb-3">
                                            <select class="form-select" id="fileFormatSelect" name="fileFormat"
                                                aria-label="File format select">
                                                <option selected hidden disabled>Choose...</option>
                                                <option value="pdf">PDF</option>
                                                <option value="csv">CSV</option>
                                                <option value="xlsx">Excel</option>
                                            </select>
                                            <button class="btn btn-primary" type="submit">Download Data</button>
                                        </div>
                                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive text-nowrap p-3" id="table-data">
                                <!-- Hoverable Table rows -->
                    <div class="card">
                        <div class="table-responsive text-nowrap p-3">
                            <table class="table table-hover dataTable" id="dataTable">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Creator</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Format</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    <!-- Existing rows here, if any -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!--/ Hoverable Table rows -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ERROR Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
        <div class="toast-container">
            <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body" id="errorToastMessage">
                        Error message goes here.
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
    <!-- ERROR End of Toast Container -->

    <!-- SUCCESS Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
        <div class="toast-container">
            <div id="successToast" class="toast align-items-center bg-success border-0" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body" id="successToastMessage">
                        Success message goes here.
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
    <!--SUCCESS End of Toast Container -->


    <script type="text/javascript">
        $(document).ready(function() {
            $('#exportTable').DataTable();

            @if (session('success_message'))
                showSuccessToast(@json(session('success_message')));
            @endif

            function showSuccessToast(message) {
                $('#successToastMessage').html(message);
                var toast = new bootstrap.Toast($('#successToast'));
                toast.show();
            }

            @if ($errors->any())
                showErrorToast(@json($errors->all()));
            @endif

            function showErrorToast(messages) {
                if (Array.isArray(messages)) {
                    messages = messages.join('<br>');
                }
                $('#errorToastMessage').html(messages);
                var toast = new bootstrap.Toast($('#errorToast'));
                toast.show();
            }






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

            function fetchData() {
                fileManager();
                setDate();
                $.ajax({
                    url: '{{ route('getMchAPIJSON', ['line1', 'VisualInspect']) }}',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        $('#bottleCounter').text(response.list.bottle !== null ? response.list.bottle +
                            " Bottle" : 'N/A');
                        $('#bottleCounterChart').text(response.list.bottle !== null ? response.list
                            .bottle : 'N/A');
                        $('#bottleCounterReject').text(response.list.reject !== null ? response.list
                            .reject + " Bottle" : 'N/A');
                        $('#bottleCounterTotal').text(response.list.total !== null ? response.list
                            .total + " Bottle" : 'N/A');
                        $('#bottleCounterTotalChart').text(response.list.total !== null ? response.list
                            .total : 0);
                        $('#speedCounter').text(response.list.speedbottle !== null ? response.list
                            .speedbottle + "Btl/Hrs" : 'N/A');
                        $('#bottleCounterA').text(response.list.bottlea !== null ? response.list
                            .bottlea + " Bottle" : 'N/A');
                        $('#bottleCounterB').text(response.list.bottleb !== null ? response.list
                            .bottleb + " Bottle" : 'N/A');

                        // Update the chart's series with new data
                        statisticsChart.updateSeries([response.list.reject, response.list.bottlea,
                            response.list.bottleb
                        ]);

                        // Update the total percentage in the donut chart
                        statisticsChart.updateOptions({
                            plotOptions: {
                                pie: {
                                    donut: {
                                        labels: {
                                            value: {
                                                formatter: function(val) {
                                                    const bottle = response.list.bottle ||
                                                        1;
                                                    return (val / bottle * 100).toFixed(2) +
                                                        '%';
                                                }
                                            },
                                            total: {
                                                formatter: function(w) {
                                                    const total = response.list.total || 0;
                                                    const bottle = response.list.bottle ||
                                                        1;
                                                    return (total / bottle * 100).toFixed(
                                                        2) + "%";
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        });

                        let resetArray = Object.values(response.reset);
                        // console.log("Converted resetArray: ", resetArray);
                        populateResetList(resetArray);
                    },
                    error: function(xhr, status, error) {
                        $('#bottleCounter').text('N/A');
                        $('#bottleCounterReject').text('N/A');
                        $('#bottleCounterTotal').text('N/A');
                        $('#speedCounter').text('N/A');
                        $('#bottleCounterA').text('N/A');
                        $('#bottleCounterB').text('N/A');
                        console.error('AJAX Error: ' + status + error);
                    }
                });
            }

            fetchData();
            setInterval(fetchData, 1000); // Fetch data every 10 seconds


        });
    </script>
@endsection
