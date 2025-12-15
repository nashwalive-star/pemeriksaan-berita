<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ env('APP_NAME', 'Sistem Berita Acara') }}</title>

    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="{{ asset('assets') }}/css/style.css">
    <link rel="shortcut icon" href="{{ asset('assets') }}/images/favicon.png" />
</head>

<body>
    <div class="container-scroller d-flex">
        <div class="container-fluid page-body-wrapper full-page-wrapper d-flex">
            <div class="content-wrapper d-flex align-items-center auth px-0">
                <div class="row w-100 mx-0">
                    <div class="col-lg-4 mx-auto">

                        <div class="auth-form-light text-left py-5 px-4 px-sm-5">


                            <h4 class="text-center">Selamat Datang</h4>
                            <h6 class="font-weight-light text-center mb-4">
                                Silakan login untuk melanjutkan
                            </h6>

                            {{-- ERROR VALIDATION --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- FORM LOGIN --}}
                            <form class="pt-3" method="POST" action="{{ route('login.post') }}">
                                @csrf

                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-lg"
                                        placeholder="Email" required>
                                </div>

                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-lg"
                                        placeholder="Password" required>
                                </div>

                                <div class="mt-3">
                                    <button type="submit"
                                        class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">
                                        SIGN IN
                                    </button>
                                </div>
                            </form>

                            <hr>

                            <div class="alert alert-info mt-3">
                                <strong>Akun Demo</strong>
                                <ul class="mb-0">
                                    <li class="mt-2">
                                        <strong>Admin</strong><br>
                                        Email: <code>admin@gmail.com</code><br>
                                        Password: <code>password</code>
                                    </li>
                                    <li class="mt-2">
                                        <strong>User</strong><br>
                                        Email: <code>user@gmail.com</code><br>
                                        Password: <code>password</code>
                                    </li>
                                    <li class="mt-2">
                                        <strong>Reviewer</strong><br>
                                        Email: <code>reviewer@gmail.com</code><br>
                                        Password: <code>password</code>
                                    </li>
                                    <li class="mt-2">
                                        <strong>Approver</strong><br>
                                        Email: <code>approver@gmail.com</code><br>
                                        Password: <code>password</code>
                                    </li>
                                </ul>
                            </div>

                            <div class="text-center mt-4 font-weight-light">
                                Tidak punya akun?
                                <span class="text-primary">Hubungi Administrator</span>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- content-wrapper ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>

    <script src="{{ asset('assets') }}/vendors/js/vendor.bundle.base.js"></script>
    <script src="{{ asset('assets') }}/js/off-canvas.js"></script>
    <script src="{{ asset('assets') }}/js/hoverable-collapse.js"></script>
    <script src="{{ asset('assets') }}/js/template.js"></script>
</body>

</html>