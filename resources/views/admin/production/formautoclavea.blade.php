@extends('layouts.app')

@section('container')
    <!-- Content -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold mb-4"><span class="text-muted fw-light">Production /</span> Pharma {{ strtoupper($config['line']) }}</h4>
            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <!-- Text alignment -->
                            <div class="d-flex justify-content-between">
                                <h3 class="mb-3 text-primary">Autoclave After {{ strtoupper($config['line']) }}</h3>
                                <small class="text-muted float-end">Satoria Aneka</small>
                            </div>
                            <!-- Text alignment -->
                            <div id="alertPlaceholder"></div> <!-- Placeholder untuk alert -->

                            <form id="formAccountSettings" method="POST" action="{{ route('formAutoclaveaPost') }}" onsubmit="return validateForm()">
                                @csrf
                                <input type="hidden" value="{{ $config['line'] }}" name="line">
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input class="form-control @error('tanggal') is-invalid @enderror" type="date" id="tanggal" name="tanggal" required autofocus />
                                        @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="nobatch" class="form-label">No Batch</label>
                                        <select class="form-select @error('nobatch') is-invalid @enderror" id="nobatch" name="nobatch" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih No Batch </option>
                                            @foreach ($config['batchList'] as $bl)
                                                <option value="{{ $bl->id }}">{{ $bl->batch }}</option>
                                            @endforeach
                                        </select>
                                        @error('nobatch')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="grup" class="form-label">Grup</label>
                                        <select class="form-select @error('grup') is-invalid @enderror" id="grup" name="grup" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Grup </option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                        @error('grup')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="shift" class="form-label">Shift</label>
                                        <select class="form-select @error('shift') is-invalid @enderror" id="shift" name="shift" required aria-label="Default select example" required>
                                            <option selected disabled hidden>Pilih Shift </option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                        </select>
                                        @error('shift')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="start" class="form-label">Start (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('start') is-invalid @enderror" id="start" name="start" required aria-describedby="button-addon1" />
                                            <button class="btn btn-outline-primary" type="button" id="generateStart">Generate</button>
                                        </div>
                                        @error('start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="end" class="form-label">End (HH.mm)</label>
                                        <div class="input-group">
                                            <input type="time" class="form-control @error('end') is-invalid @enderror" id="end" name="end" required aria-describedby="button-addon2" />
                                            <button class="btn btn-outline-primary" type="button" id="generateEnd">Generate</button>
                                        </div>
                                        @error('end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="durasitotal" class="form-label">Durasi Total (HH.mm)</label>
                                        <input class="form-control @error('durasitotal') is-invalid @enderror" type="time" id="durasitotal" name="durasitotal" readonly />
                                        @error('durasitotal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="inputbotol" class="form-label">Input Botol</label>
                                        <input class="form-control @error('inputbotol') is-invalid @enderror" type="number" id="inputbotol" name="inputbotol" readonly />
                                        @error('inputbotol')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="rejectpatahring" class="form-label">Reject Hanger Patah Ring</label>
                                        <input class="form-control @error('rejectpatahring') is-invalid @enderror" type="number" id="rejectpatahring" name="rejectpatahring" placeholder="Enter Reject  Hanger Patah Ring (Opsional)" />
                                        @error('rejectpatahring')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="rejectpatahlidah" class="form-label">Reject Hanger Patah Lidah</label>
                                        <input class="form-control @error('rejectpatahlidah') is-invalid @enderror" type="number" id="rejectpatahlidah" name="rejectpatahlidah" placeholder="Enter Reject  Hanger Patah Lidah (Opsional)" />
                                        @error('rejectpatahlidah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="rejectpatahlelehan" class="form-label">Reject Hanger Patah Lelehan</label>
                                        <input class="form-control @error('rejectpatahlelehan') is-invalid @enderror" type="number" id="rejectpatahlelehan" name="rejectpatahlelehan" placeholder="Enter Reject  Hanger Patah Lelehan (Opsional)" />
                                        @error('rejectpatahlelehan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="rejectbocor" class="form-label">Reject Bocor</label>
                                        <input class="form-control @error('rejectbocor') is-invalid @enderror" type="number" id="rejectbocor" name="rejectbocor" placeholder="Enter Reject Bocor (Opsional)" />
                                        @error('rejectbocor')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="sampelipc" class="form-label">Sampel IPC</label>
                                        <input class="form-control @error('sampelipc') is-invalid @enderror" type="number" id="sampelipc" name="sampelipc" placeholder="Enter Sampel IPC (Opsional)" />
                                        @error('sampelipc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="outputinvispek" class="form-label">Output Masuk Inspeksi</label>
                                        <input class="form-control @error('outputinvispek') is-invalid @enderror" type="number" id="outputinvispek" name="outputinvispek" readonly />
                                        @error('outputinvispek')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="startlineclearance" class="form-label">Start Line Clearance (HH.mm)</label>
                                        <input class="form-control @error('startlineclearance') is-invalid @enderror" type="time" id="startlineclearance" name="startlineclearance" required />
                                        @error('startlineclearance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="endlineclearance" class="form-label">End Line Clearance (HH.mm)</label>
                                        <input class="form-control @error('endlineclearance') is-invalid @enderror" type="time" id="endlineclearance" name="endlineclearance" required />
                                        @error('endlineclearance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="totallineclearance" class="form-label">Total Line Clearance (HH.mm)</label>
                                        <input class="form-control @error('totallineclearance') is-invalid @enderror" type="time" id="totallineclearance" name="totallineclearance" readonly />
                                        @error('totallineclearance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="komentar" class="form-label">Note</label>
                                        <textarea class="form-control @error('komentar') is-invalid @enderror" id="komentar" name="komentar" placeholder="Enter Note (Opsional)"></textarea>
                                        @error('komentar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2" id="batchInput">Save Changes</button>
                                        <div class="btn btn-primary ps-4 pe-4" id="batchLoading" readonly hidden><i class='bx bx-loader-alt bx-spin'></i></div>
                                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->

                        <!-- Toast Container -->
                        <div aria-live="polite" aria-atomic="true" class="position-relative">
                            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                                <!-- Success Toast -->
                                <div id="successToast" class="toast align-items-center bg-success border-0"
                                    role="alert" aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body">
                                            @if (session()->has('success'))
                                                {{ session('success') }}
                                            @endif
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                            data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>
                                <!-- Error Toast -->
                                <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body">
                                            @if (session()->has('errors'))
                                                {{ session('errors')->first() }}
                                            @endif
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                            data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>


    <script type="text/javascript">
        var batchList = @json($config['batchList']);
        var fillingList = @json($config['autoclaveb']);
        var batch = $('#nobatch');
        function validateForm() {
            let isValid = true;
            const form = $('#formAccountSettings');
            const inputs = form.find('input, select, textarea');

            inputs.each(function() {
                if ($(this).attr('required') && !$(this).val()) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            var batchVal = batch.val();
            var selectedBatch = batchList.find(b => b.id == batchVal);

            if (selectedBatch && (selectedBatch.autoclaveb === 0)) {
                alert('Batch ' + selectedBatch.batch + ' from form autoclave before has not been submitted yet.');
                isValid = false;
            }

            if (isValid) {
                $('#batchInput').attr('hidden', true);
                $('#batchLoading').removeAttr('hidden');
                form.submit(); // Submit form secara manual jika validasi berhasil
            }

            return false; // Pastikan form tidak disubmit secara default
        }

        $(document).ready(function() {
            batch.on('change', function() {
                var batchVal = batch.val();
                var filling = fillingList.find(f => f.batch == batchVal);
                // console.log(filling.hasilbaik)
                if (filling) {
                    $('#inputbotol').val(filling.outputmasukchamber);
                } else {
                    $('#inputbotol').val('');
                }
            });

            @if (session()->has('success'))
                var successToast = new bootstrap.Toast($('#successToast')[0]);
                successToast.show();
            @endif

            @if (session()->has('errors'))
                var errorToast = new bootstrap.Toast($('#errorToast')[0]);
                errorToast.show();
            @endif
            // Set the current date in the tanggal field
            const today = new Date().toISOString().split('T')[0];
            $('#tanggal').val(today);

            // Generate current time function
            function generateCurrentTime() {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                return `${hours}:${minutes}`;
            }

            function calculateOutputMasukVispek() {
                // Get values from input fields
                const inputBotol = parseInt($('#inputbotol').val()) || 0;
                const rejectpatahring = parseInt($('#rejectpatahring').val()) || 0;
                const rejectpatahlidah = parseInt($('#rejectpatahlidah').val()) || 0;
                const rejectpatahlelehan = parseInt($('#rejectpatahlelehan').val()) || 0;
                const rejectbocor = parseInt($('#rejectbocor').val()) || 0;
                const sampelipc = parseInt($('#sampelipc').val()) || 0;


                // Calculate "Output Masuk Vispek"
                const outputMasukVispek = inputBotol - rejectpatahring - rejectpatahlidah - rejectpatahlelehan - rejectbocor - sampelipc;

                // Update output masuk Vispek input field
                $('#outputinvispek').val(outputMasukVispek);
            }

            // Function to calculate "Total Waktu"
            function calculateTotalWaktu() {
                const startTime = $('#startlineclearance').val();
                const endTime = $('#endlineclearance').val();

                if (startTime && endTime) {
                    const start = new Date(`2000-01-01T${startTime}`);
                    const end = new Date(`2000-01-01T${endTime}`);

                    // Handle case where end time is before start time
                    if (end < start) {
                        end.setDate(end.getDate() + 1);
                    }

                    // Calculate duration in milliseconds
                    const durationMs = end - start;

                    // Convert duration to hours and minutes
                    const durationHours = Math.floor(durationMs / (1000 * 60 * 60));
                    const durationMinutes = Math.floor((durationMs % (1000 * 60 * 60)) / (1000 * 60));

                    // Format duration
                    const totallineclearance =
                        `${String(durationHours).padStart(2, '0')}:${String(durationMinutes).padStart(2, '0')}`;

                    // Update total waktu input field
                    $('#totallineclearance').val(totallineclearance);
                }
            }

            // Call calculateOutputMasukVispek initially and whenever any of the relevant input values change
            $('#inputbotol, #rejectpatahring, #rejectpatahlidah, #rejectpatahlelehan, #rejectbocor, #sampelipc').on('input',
                calculateOutputMasukVispek);

            // Set the current time for the start field when the generate button is clicked
            $('#generateStart').on('click', function() {
                const currentTime = generateCurrentTime();
                $('#start').val(currentTime);
                calculateDuration();
            });

            // Set the current time for the end field when the generate button is clicked
            $('#generateEnd').on('click', function() {
                const currentTime = generateCurrentTime();
                $('#end').val(currentTime);
                calculateDuration();
            });

            // Calculate duration based on end and start times
            function calculateDuration() {
                const startTime = $('#start').val();
                const endTime = $('#end').val();
                if (startTime && endTime) {
                    const [startHours, startMinutes] = startTime.split(':').map(Number);
                    const [endHours, endMinutes] = endTime.split(':').map(Number);

                    let durationHours = endHours - startHours;
                    let durationMinutes = endMinutes - startMinutes;

                    if (durationMinutes < 0) {
                        durationMinutes += 60;
                        durationHours -= 1;
                    }

                    if (durationHours < 0) {
                        durationHours += 24;
                    }

                    const duration =
                        `${String(durationHours).padStart(2, '0')}:${String(durationMinutes).padStart(2, '0')}`;
                    $('#durasitotal').val(duration);
                }
            }

            // Add event listeners to recalculate duration when start or end times change
            $('#startlineclearance, #endlineclearance').on('change', calculateTotalWaktu);
            $('#start').on('change', calculateDuration);
            $('#end').on('change', calculateDuration);
        });
    </script>
@endsection
