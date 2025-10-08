<link href="{{ asset('backend/css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Toastr style -->
<link href="{{ asset('backend/css/plugins/toastr/toastr.min.css') }}" rel="stylesheet">

<!-- Gritter -->
<link href="{{ asset('backend/js/plugins/gritter/jquery.gritter.css') }}" rel="stylesheet">

<link href="{{ asset('backend/css/animate.css') }}" rel="stylesheet">

<link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('global/css/loading.css') }}">

<link rel="stylesheet" href="{{ asset('global/css/toastr.css') }}">

<link rel="stylesheet" href="{{ asset('backend/css/pagination.css') }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.23.0/sweetalert2.min.css">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">

<link rel="stylesheet"
    href="{{ asset('backend/css/main.css') }}?v={{ fileatime(public_path('backend/css/main.css')) }}">

<link type="text/css" rel="stylesheet" href="{{ asset('backend/css/image-uploader.min.css') }}">


@stack('style')
