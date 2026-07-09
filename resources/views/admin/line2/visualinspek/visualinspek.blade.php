@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between pb-0">
                            <div class="card-title mb-0">
                                <h5 class="m-0 me-2">Today Machine Statistics</h5>
                                <small class="text-muted">
                                    <div id="bottleCounterChart"></div> Total Produced
                                </small>
                            </div>
                        </div>
                        <d9iv class="card-body">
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
                        </d9iv>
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
                                <input type="hidden" value="line2_MCHvisualinspect" name="tableName">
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

{{--    Data table render--}}
    <script type="text/javascript">
        const cardColor = config.colors.white;
        const headingColor = config.colors.headingColor;
        const axisColor = config.colors.axisColor;

        // Initial chart configuration
        const chartOrderStatistics = document.querySelector('#orderStatisticsChart'),
            orderChartConfig = {
                chart: {
                    height: 165,
                    width: 130,
                    type: 'donut'
                },
                labels: ['Reject', 'Bottle A', 'Bottle B'],
                series: [0, 0, 0], // Initial empty data
                colors: [config.colors.danger, config.colors.secondary, config.colors.info],
                stroke: {
                    width: 5,
                    colors: cardColor
                },
                dataLabels: {
                    enabled: false,
                    formatter: function(val, opt) {
                        return parseInt(val) + '%';
                    }
                },
                legend: {
                    show: false
                },
                grid: {
                    padding: {
                        top: 0,
                        bottom: 0,
                        right: 15
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '75%',
                            labels: {
                                show: true,
                                value: {
                                    fontSize: '1.5rem',
                                    fontFamily: 'Public Sans',
                                    color: headingColor,
                                    offsetY: -15,
                                    formatter: function(val) {
                                        return parseInt(val) + '%';
                                    }
                                },
                                name: {
                                    offsetY: 20,
                                    fontFamily: 'Public Sans'
                                },
                                total: {
                                    show: true,
                                    fontSize: '0.8125rem',
                                    color: axisColor,
                                    label: 'Passed',
                                    formatter: function(w) {
                                        return '0%'; // Initial value
                                    }
                                }
                            }
                        }
                    }
                }
            };
    </script>

{{--    Reset List --}}
    <script type="text/javascript">
        function formatNumber(number) {
            return new Intl.NumberFormat('en-US', {
                notation: 'compact',
                compactDisplay: 'short'
            }).format(number);
        }

        function createListItem(resetItem) {
            return `
            <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-danger">
                        <i class="bx bx-alarm"></i>
                    </span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="mb-0">Reset Data</h6>
                        <small class="text-muted">${resetItem.data.date}</small>
                    </div>
                    <div>
                        <small class="fw-semibold">
                            <span class="badge bg-info">Produced: ${formatNumber(resetItem.data.bottle)}</span>
                            <span class="badge bg-success">Passed: ${formatNumber(resetItem.data.total)}</span>
                            <span class="badge bg-danger">Reject: ${formatNumber(resetItem.data.reject)}</span>
                        </small>
                    </div>
                </div>
            </li>
        `;
        }
        // Function to append the list items to the UL
        function populateResetList(resetArray) {
            const resetList = $('#reset-list');
            resetList.empty();
            resetArray.forEach(item => {
                const listItem = createListItem(item);
                resetList.append(listItem);
            });
            new PerfectScrollbar('#reset-list', {
                wheelPropagation: false
            });
        }
    </script>

{{--    Script tanggal--}}
    <script type="text/javascript">
        function populateDates(selectId) {
            let select = $(selectId);
            select.empty(); // Clear previous options
            select.append('<option selected hidden disabled>Pilih tanggal</option>'); // Add default option

            let currentDate = new Date();
            for (let i = 0; i < 28; i++) {
                let dateOption = new Date();
                dateOption.setDate(currentDate.getDate() - i);
                let dateString = dateOption.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                if (i === 0) {
                    select.append(`<option value="${i}">Hari ini</option>`);
                } else {
                    select.append(`<option value="${i}">${dateString}</option>`);
                }
            }
        }

        populateDates('#startDateSelect');
        populateDates('#endDateSelect');
    </script>


{{--    FileManager--}}
    <script type="text/javascript">
        // Initialize DataTable
        var table = $('#dataTable').DataTable();

        function getStatusText(status) {
            switch (status) {
                case "0":
                    return 'waiting';
                case '1':
                    return 'processing';
                case '2':
                    return 'success';
                case '3':
                    return 'failed';
                default:
                    return 'unknown';
            }
        }

        function getStatusClass(status) {
            switch (status) {
                case '0':
                    return 'secondary'; // waiting -> secondary color
                case '1':
                    return 'warning'; // processing -> warning color
                case '2':
                    return 'success'; // success -> success color
                case '3':
                    return 'danger'; // failed -> danger color
                default:
                    return 'dark'; // unknown or default
            }
        }

        function generateActionButtons(item) {
            let buttonsHtml = '';
            if (item.status === '2') {
                // Download button
                buttonsHtml += `<a href="${item.link}" class="btn btn-info p-1" download>
                            <i class="bx bx-download bx-xs"></i>
                        </a>`;
            } else {
                // Retry button
                buttonsHtml += `
            <form action="{{route('export-retry')}}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" value="${item.id}" name="id">
                <button type="submit" class="btn btn-danger p-1">
                    <i class="bx bx-refresh bx-xs"></i>
                </button>
            </form>
        `;
            }

            // Delete button
            buttonsHtml += `
        <form action="{{route('export-deleted')}}" method="POST" class="d-inline" onsubmit="return confirm('Data akan dihapus ?')">
            @csrf
            @method('DELETE')
            <input type="hidden" value="${item.id}" name="id">
            <button type="submit" class="btn btn-danger p-1">
                <i class="bx bx-trash bx-xs"></i>
            </button>
        </form>
    `;

            return `<div class="btn-group" role="group" aria-label="Actions">${buttonsHtml}</div>`;
        }

        // Function to fetch data and add to DataTable
        function fileManager() {
            $.ajax({
                url: '{{ route('fileManagerListApi') }}', // Replace with your API endpoint
                method: 'GET',
                success: function(response) {
                    // Clear the table first (optional)
                    table.clear();

                    // Assuming response is an array of objects
                    response.forEach(function(item, index) {
                        table.row.add([
                            index + 1, // No
                            item.file, // Name
                            item.creator, // Creator
                            item.start, // Start
                            item.end, // End
                            item.format, //format
                            `<span class="badge bg-label-${getStatusClass(item.status)}">${getStatusText(item.status)}</span>`, // Status
                            generateActionButtons(item) // Actions
                        ]);
                    });

                    // Draw the table
                    table.draw();
                },
                error: function() {
                    // console.log('Error fetching data');
                }
            });
        }

        // Handle delete confirmation
        $('.delete-btn').on('click', function() {
            var form = $(this).closest('form');
            if (confirm('Are you sure you want to delete this item?')) {
                form.submit();
            } else {
                alert('Deletion cancelled.');
            }
        });
    </script>

    {{--    Utils--}}
    <script type="text/javascript">

        $(document).ready(function() {
        // Create the chart once
        const statisticsChart = new ApexCharts(chartOrderStatistics, orderChartConfig);
        statisticsChart.render();
        function fetchData() {
            $.ajax({
                url: '{{ route('getMchAPIJSONStcVILineII') }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    $('#bottleCounterChart').text(response.bottle !== null ? response.bottle : 'N/A');
                    $('#bottleCounterTotalChart').text(response.total !== null ? response.total : 0);
                    // Update the chart's series with new data
                    statisticsChart.updateSeries([response.reject, response.bottlea,
                        response.bottleb
                    ]);

                    // Update the total percentage in the donut chart
                    statisticsChart.updateOptions({
                        plotOptions: {
                            pie: {
                                donut: {
                                    labels: {
                                        value: {
                                            formatter: function(val) {
                                                const bottle = response.bottle ||
                                                    1;
                                                return (val / bottle * 100).toFixed(2) +
                                                    '%';
                                            }
                                        },
                                        total: {
                                            formatter: function(w) {
                                                const total = response.total || 0;
                                                const bottle = response.bottle ||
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

                    populateResetList(resetArray);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error: ' + status + error);
                }
            });
        }
            fileManager()
            setInterval(fetchData,1000);
        });
    </script>
@endsection
