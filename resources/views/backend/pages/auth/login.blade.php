<!DOCTYPE html>
<html>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INSPINIA | Login</title>

    <link href="{{ asset('backend/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">

    <link href="{{ asset('backend/css/animate.css')}}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('global/css/toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('global/css/loading.css') }}">

</head>

<body class="gray-bg">

    <div id="loadingOverlay">
        <div id="loading"></div>
    </div>

    <div class="middle-box text-center loginscreen animated fadeInDown">
        <div>
            <div>

                <h1 class="logo-name">IN+</h1>

            </div>
            <h3>Welcome to IN+</h3>
            </p>
            <p>Login in. To see it in action.</p>

            <form class="m-t" role="form" id="myForm">
                <div class="form-group">
                    <input type="email" class="form-control" name="email" placeholder="Email" required="">
                </div>

                <div class="form-group">
                    <input type="password" class="form-control" name="password" placeholder="Password" required="">
                </div>

                {{-- <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked" checked>
                    <label class="form-check-label" for="flexCheckChecked">
                        Checked checkbox
                    </label>
                </div> --}}

                <button type="submit" class="btn btn-primary block full-width m-b">Login</button>

                {{-- <a href="#"><small>Forgot password?</small></a> --}}
                {{-- <p class="text-muted text-center"><small>Do not have an account?</small></p> --}}
                {{-- <a class="btn btn-sm btn-white btn-block" href="register.html">Create an account</a> --}}
            </form>
        </div>
    </div>

    <!-- Mainly scripts -->
    <script src="{{ asset('backend/js/jquery-3.1.1.min.js')}}"></script>
    <script src="{{ asset('backend/js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('global/js/toastr.js') }}"></script>

    <script>
        $(function () {
            $('#myForm').on('submit', function (e) {
                e.preventDefault();


                $.ajax({
                    url: '{{ route('admin.authenticate') }}',
                    method: 'POST',
                    data: $(this).serializeArray(),
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    beforeSend: () => {
                        $("#loadingOverlay").show();
                    },
                    success: (res) => {
                        window.location.href = res.redirect
                    },
                    error: (xhr) => {
                        datgin.error(xhr.responseJSON?.message || 'Đã có lỗi xảy ra. Vui lòng thử lại sau!')
                    },
                    complete: function () {
                        $("#loadingOverlay").hide();
                    },

                })
            })

        })
    </script>

</body>

</html>
