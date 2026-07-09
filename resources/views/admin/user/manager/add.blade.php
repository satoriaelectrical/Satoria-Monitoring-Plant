@extends('layouts.app')

@section('container')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Tambah User /</span> Account</h4>

            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-4">
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <form id="formAccountSettings" method="POST" action="{{ route('user-post') }}"
                                onsubmit="return false">
                                @csrf
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input class="form-control" type="text" id="nama" name="nama"
                                            placeholder="Masukan Nama anda..." autofocus />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="jabatan" class="form-label">Jabatan</label>
                                        <input class="form-control" type="text" name="jabatan" id="jabatan"
                                            placeholder="Jabatan anda..." />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input class="form-control" type="email" id="email" name="email"
                                            placeholder="xxxx.x@example.com" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status"
                                            aria-label="Default select example">
                                            <option selected disabled hidden>Pilih Role </option>
                                            <option value="0">User</option>
                                            <option value="1">Admin</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <div class="form-password-toggle">
                                            <label class="form-label" for="password">Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password"
                                                    class="form-control @error('password') is-invalid @enderror"
                                                    id="password" name="password"
                                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                                    aria-describedby="password" />
                                                <span class="input-group-text cursor-pointer"><i
                                                        class="bx bx-hide"></i></span>
                                            </div>
                                            @error('password')
                                                <div class="invalid-feedback text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <div class="form-password-toggle">
                                            <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                                            <div class="input-group input-group-merge">
                                                <input type="password"
                                                    class="form-control @error('confirmPassword') is-invalid @enderror"
                                                    id="confirmPassword" name="confirmPassword"
                                                    placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                                    aria-describedby="confirmPassword" />
                                                <span class="input-group-text cursor-pointer"><i
                                                        class="bx bx-hide"></i></span>
                                            </div>
                                            @error('confirmPassword')
                                                <div class="invalid-feedback text-danger">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="submit" class="btn btn-primary me-2" onclick="submitForm()">Save
                                            Changes</button>
                                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->

                        <!-- Toast Container -->
                        <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3">
                            <div class="toast-container">
                                <div id="errorToast" class="toast align-items-center bg-danger border-0" role="alert"
                                    aria-live="assertive" aria-atomic="true">
                                    <div class="d-flex">
                                        <div class="toast-body" id="errorToastMessage">
                                            Error message goes here.
                                        </div>
                                        <button type="button" class="btn-close btn-close-white me-2 m-auto"
                                            data-bs-dismiss="toast" aria-label="Close"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End of Toast Container -->

                    </div>
                </div>
            </div>
        </div>
        <!-- / Content -->
    </div>

    <script type="text/javascript">
    $(document).ready(function() {
        @if ($errors->any())
            showErrorToast(@json($errors->all()));
        @endif
    });

    function submitForm() {
        var nama = $('#nama').val();
        var jabatan = $('#jabatan').val();
        var email = $('#email').val();
        var status = $('#status').val();
        var password = $('#password').val();
        var confirmPassword = $('#confirmPassword').val();

        var errors = [];

        if (!nama) {
            errors.push("Nama tidak boleh kosong.");
        }
        if (!jabatan) {
            errors.push("Jabatan tidak boleh kosong.");
        }
        if (!email) {
            errors.push("E-mail tidak boleh kosong.");
        }
        if (!status || status === "Pilih Role") {
            errors.push("Status harus dipilih.");
        }
        if (!password) {
            errors.push("Password tidak boleh kosong.");
        }
        if (password !== confirmPassword) {
            errors.push("Password dan konfirmasi password tidak cocok.");
        }

        if (errors.length > 0) {
            showErrorToast(errors);
            return false;
        }

        $('#formAccountSettings').attr('onsubmit', 'return true');

        // If no errors, submit the form (this can be an AJAX request or a normal form submission)
        $('#formAccountSettings').off('submit').submit(); // Submit the form normally
    }

    function showErrorToast(messages) {
        if (Array.isArray(messages)) {
            messages = messages.join('<br>');
        }
        $('#errorToastMessage').html(messages);
        var toast = new bootstrap.Toast($('#errorToast'));
        toast.show();
    }
    </script>
@endsection
