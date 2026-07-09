@extends('layouts.app')

@section('container')
    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- Content -->

        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">User /</span> Account</h4>

            <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-pills flex-column flex-md-row mb-3">
                        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
                            <form action="{{ route('profile') }}" method="GET">
                                <input type="hidden" value="{{ $user->id }}" name="idData">
                                <button class="nav-link active" type="submit"><i class="bx bx-user me-1"></i> Account</button>
                            </form>
                        </li>
                        <li class="nav-item {{ Request::is('setting') ? 'active' : '' }}">
                            <form action="{{ route('setting') }}" method="GET">
                                <input type="hidden" value="{{ $user->id }}" name="idData">
                                <button class="nav-link" type="submit"><i class="bx bx-lock"></i> Settings</button>
                            </form>
                        </li>
                    </ul>
                    <div class="card mb-4">
                        <h5 class="card-header">Profile Details</h5>
                        <!-- Account -->
                        <hr class="my-0" />
                        <div class="card-body">
                            <form id="formAccountSettings" method="POST" action="{{ route('profile-update') }}" onsubmit="return false">
                                @csrf
                                <input type="hidden" name="idData" value="{{ $user->id }}">

                                <!-- Display Success Message -->
                                @if (session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <!-- Display Validation Errors -->
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input class="form-control @error('nama') is-invalid @enderror" type="text" id="nama" name="nama" value="{{ old('nama', $user->name) }}" placeholder="Masukan Nama anda..." disabled autofocus />
                                        @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="jabatan" class="form-label">Jabatan</label>
                                        <input class="form-control @error('jabatan') is-invalid @enderror" type="text" name="jabatan" id="jabatan" value="{{ old('jabatan', $user->jabatan) }}" placeholder="Jabatan anda..." disabled />
                                        @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" placeholder="xxxx.x@example.com" disabled />
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-primary me-2" id="editButton">Edit</button>
                                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!-- /Account -->
                    </div>
                    <div class="card">
                        <h5 class="card-header">Delete Account</h5>
                        <div class="card-body">
                            <div class="mb-3 col-12 mb-0">
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading fw-bold mb-1">Are you sure you want to delete your account?</h6>
                                    <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                                </div>
                            </div>
                            <form id="formAccountDeactivation" method="post" onsubmit="return false">
                                <input type="hidden" name="idData" value="{{ $user->id }}">
                                <div class="alert alert-danger" id="errorDiv" style="display: none;">
                                    harap dicentang dulu
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation" />
                                    <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
                                </div>
                                <button id='buttonDelete' type="button" class="btn btn-danger deactivate-account">Deactivate Account</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- / Content -->

        <script type="text/javascript">
            $(document).ready(function() {
                var formdec = $('#formAccountDeactivation')
                var btnDel = $('#buttonDelete')
                var errorDiv = $('#errorDiv')
                btnDel.click(function () {
                    var btnCheck = $('#accountActivation')
                    if(btnCheck.prop('checked')){
                        // console.log('clicked')
                        var csrfToken = '{{ csrf_token() }}';
                        var csrfField = $('<input>').attr({
                            type: 'hidden',
                            name: '_token',
                            value: csrfToken
                        });
                        formdec.append(csrfField);
                        formdec.attr('onsubmit','return true')
                        formdec.attr('action','{{route('profile-Delete')}}')
                        formdec.submit()
                    } else {
                        // Display error message
                        errorDiv.show().text("Please confirm your account deactivation by checking the checkbox.");
                    }
                })
            });
        </script>

        <script type="text/javascript">
            $(document).ready(function() {
                $('#editButton').click(function() {
                    var form = $('#formAccountSettings');
                    var $inputs = form.find('input');

                    if ($(this).text() === 'Edit') {
                        form.attr('action','{{route('profile-update')}}')
                        $inputs.prop('disabled', false);
                        $('#formInputKelas').attr('disabled',false)
                        $(this).text('Save changes').attr('type', 'submit');
                    } else {
                        var csrfToken = '{{ csrf_token() }}';
                        var csrfField = $('<input>').attr({
                            type: 'hidden',
                            name: '_token',
                            value: csrfToken
                        });
                        form.append(csrfField);
                        form.attr('onsubmit','return true')
                        form.submit();
                    }
                });
            });
        </script>
    @endsection
