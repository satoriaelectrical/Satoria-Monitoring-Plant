@extends('layouts.app')

@section('container')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row">
                <div class="col">
                    <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Monitoring/</span> File Manajer</h4>
                    <div class="mb-3 col-12 mb-0">
                        <div class="alert alert-info">
                            <h6 class="alert-heading fw-bold mb-1">Pengaturan Pengunduhan Data !!</h6>
                            <p class="mb-0">Jika Umur File telah melebihi 7 hari maka akan dihapus!!</p>
                        </div>
                    </div>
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
                                        <th>Machine</th>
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

    <!-- SUCCESS Toast Container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
        <div class="toast-container">
            <div id="successToast" class="toast align-items-center bg-success border-0" role="alert" aria-live="assertive"
                aria-atomic="true">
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


    <script>
        $(document).ready(function() {
            @if (session('success'))
                showSuccessToast(@json(session('success')));
            @endif

            function showSuccessToast(message) {
                $('#successToastMessage').html(message);
                var toast = new bootstrap.Toast($('#successToast'));
                toast.show();
            }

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
                } else if (item.status === '3'){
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
            function fetchData() {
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
                                item.mch,
                                item.format, //format
                                `<span class="badge bg-label-${getStatusClass(item.status)}">${getStatusText(item.status)}</span>`, // Status
                                generateActionButtons(item) // Actions
                            ]);
                        });

                        // Draw the table
                        table.draw();
                    },
                    error: function() {
                        console.log('Error fetching data');
                    }
                });
            }

            // Fetch data initially
            fetchData();

            // Fetch data every 1 second
            setInterval(fetchData, 5000);

            // Handle delete confirmation
            $('.delete-btn').on('click', function() {
                var form = $(this).closest('form');
                if (confirm('Are you sure you want to delete this item?')) {
                    form.submit();
                } else {
                    alert('Deletion cancelled.');
                }
            });
        });
    </script>
@endsection
