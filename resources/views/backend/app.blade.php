<!DOCTYPE html>
<html>

<head>

    @include('backend.includes.seo')

    @include('backend.includes.style')

    @FilemanagerScript
</head>

<body>
    <div id="loadingOverlay">
        <div id="loading"></div>
    </div>

    <div id="wrapper">

        <nav class="navbar-default navbar-static-side" role="navigation">
            @include('backend.includes.sidebar')
        </nav>

        <div id="page-wrapper" class="gray-bg dashbard-1">
            <div class="row border-bottom">
                @include('backend.includes.header')
            </div>

            @yield('content')

        </div>

        {{-- @include('backend.includes.chat') --}}

    </div>

    @include('backend.includes.script')

</body>

</html>
