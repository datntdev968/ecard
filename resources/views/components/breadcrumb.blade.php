<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <ol class="breadcrumb">
            <li>
                <a href="{{ url('admin') }}">Home</a>
            </li>
            @foreach ($items as $item)
                @isset($item['url'])
                    <li>
                        <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                    </li>
                @else
                    <li class="active">
                        <strong>{{ $item['title'] }}</strong>
                    </li>
                @endisset

            @endforeach
        </ol>
    </div>
    <div class="col-lg-2"></div>
</div>
