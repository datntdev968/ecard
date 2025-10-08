<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $user->config?->title }}</title>

    <meta name="description" content="{{ $user->config?->meta_description }}">
    <meta name="robots" content="index, follow">

    <meta property="og:title" content="{{ $user->config?->meta_title }}">
    <meta property="og:description" content="{{ $user->config?->meta_description }}">
    {{-- <meta property="og:image" content="{{ $metaOgImage ?? asset('uploads/og-image.jpg') }}"> --}}
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ showImage($user->config?->favicon) }}">

    <link rel="stylesheet" href="{{ asset('global/css/font-awesome.css') }}">

    <link rel="stylesheet" href="{{ asset('global/css/toastr.css') }}">

    <link rel="stylesheet" href="{{ asset('global/css/loading.css') }}">

    <link rel="stylesheet"
        href="{{ asset('frontend/css/home.css') }}?v={{ fileatime(public_path('frontend/css/home.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('frontend/css/utilities.css') }}?v={{ fileatime(public_path('frontend/css/utilities.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('frontend/css/fancybox.min.css') }}?v={{ fileatime(public_path('frontend/css/fancybox.min.css')) }}">


</head>

<body>
    <div id="loadingOverlay">
        <div id="loading"></div>
    </div>

    <section class="home-page"
        style="background-image: url('https://me.proid.vn/wp-content/uploads/2025/04/white-fabric-texture-background-design-element.jpg')">
        <div class="home-page-inner">
            <div class="tab-wrapper">
                <ul class="tab-buttons">
                    <li>
                        <button data-tab="tab1" class="active">
                            Trang chủ
                        </button>
                    </li>
                    <li>
                        <button data-tab="tab2">
                            Giới thiệu
                        </button>
                    </li>
                    <li>
                        <button data-tab="tab3">
                            Hình ảnh
                        </button>
                    </li>
                    <li>
                        <button data-tab="tab4">
                            Video
                        </button>
                    </li>
                    <li>
                        <button data-tab="tab5">
                            Cửa hàng
                        </button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="tab1" class="tab-pane active">
                        <div class="tab-home">
                            <img class="img-inner" src="{{ showImage($user->banner) }}"
                                alt="{{ showImage($user->banner) }}">
                            <div class="info-person">
                                <div class="avatar">
                                    <img src="{{ showImage($user->avatar) }}" alt="{{ showImage($user->avatar) }}">
                                </div>
                                <div class="name">
                                    {{ $user->full_name }}
                                    <svg aria-hidden="true" class="e-font-icon-svg e-fas-check-circle"
                                        viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M504 256c0 136.967-111.033 248-248 248S8 392.967 8 256 119.033 8 256 8s248 111.033 248 248zM227.314 387.314l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.249-16.379-6.249-22.628 0L216 308.118l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.249 16.379 6.249 22.628.001z">
                                        </path>
                                    </svg>
                                </div>
                                {{-- <div class="job">Giám đốc điều hành</div>
                                <div class="company">Công ty cổ phần bia - rượu - nước giải khát sài gòn</div> --}}
                                <div class="job">
                                    {!! $user->bio !!}
                                </div>
                                <div class="button-group">
                                    <button>
                                        Lưu danh bạ
                                    </button>
                                    <a target="_blank" href="tel:{{ $user->phone }}">
                                        <button>
                                            Trao đổi liên hệ
                                        </button>
                                    </a>

                                </div>
                            </div>

                            <div class="social">

                                @foreach ($user->socials ?? [] as $social)
                                    <a href="{{ $social->url ?? 'javascript:void(0)' }}"
                                        {{ $social->url ? 'target="_blank"' : '' }} class="item">
                                        <div class="icon">
                                            <img src="{{ showImage($social->path) }}"
                                                alt="{{ showImage($social->path) }}">
                                        </div>
                                        <div class="name">Phone</div>
                                    </a>
                                @endforeach

                                <a href="javascript:void(0);" class="item copy-link"
                                    data-link="{{ url('/') . '?uuid=' . $user->uuid }}">
                                    <div class="icon has-bg">
                                        <svg width="64px" height="64px" viewBox="0 0 16 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M11 6C12.6569 6 14 4.65685 14 3C14 1.34315 12.6569 0 11 0C9.34315 0 8 1.34315 8 3C8 3.22371 8.02449 3.44169 8.07092 3.65143L4.86861 5.65287C4.35599 5.24423 3.70652 5 3 5C1.34315 5 0 6.34315 0 8C0 9.65685 1.34315 11 3 11C3.70652 11 4.35599 10.7558 4.86861 10.3471L8.07092 12.3486C8.02449 12.5583 8 12.7763 8 13C8 14.6569 9.34315 16 11 16C12.6569 16 14 14.6569 14 13C14 11.3431 12.6569 10 11 10C10.2935 10 9.644 10.2442 9.13139 10.6529L5.92908 8.65143C5.97551 8.44169 6 8.22371 6 8C6 7.77629 5.97551 7.55831 5.92908 7.34857L9.13139 5.34713C9.644 5.75577 10.2935 6 11 6Z"
                                                fill="#000000"></path>
                                        </svg>
                                    </div>
                                    <div class="name">Chia sẻ</div>
                                </a>

                            </div>
                        </div>
                    </div>
                    <div id="tab2" class="tab-pane">
                        <div class="tab-about-us tab-responsive">
                            <div class="noi-dung">
                                {!! $user->introduce !!}
                            </div>
                        </div>
                    </div>

                    <div id="tab3" class="tab-pane">
                        <div class="tab-images tab-responsive">

                            @foreach ($user->images as $image)
                                <a href="{{ showImage($image->path) }}" class="item" data-fancybox="images">
                                    <img src="{{ showImage($image->path) }}" alt="{{ showImage($image->path) }}">
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div id="tab4" class="tab-pane">
                        <div class="tab-video tab-responsive">
                            @foreach ($user->videos as $video)
                                @php
                                    $link = $video->link;

                                    // Nếu là link youtu.be → chuyển thành dạng embed
                                    if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]+)/', $link, $matches)) {
                                        $embedLink = 'https://www.youtube.com/embed/' . $matches[1];
                                    }
                                    // Nếu là link youtube.com/watch?v=... → chuyển thành embed
                                    elseif (preg_match('/v=([a-zA-Z0-9_-]+)/', $link, $matches)) {
                                        $embedLink = 'https://www.youtube.com/embed/' . $matches[1];
                                    } else {
                                        $embedLink = $link; // fallback
                                    }
                                @endphp

                                <div class="item">
                                    <iframe width="100%" height="400" src="{{ $embedLink }}" title="Video"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            @endforeach

                        </div>
                    </div>
                    <div id="tab5" class="tab-pane">
                        <div class="tab-shop tab-responsive">
                            <div class="row">

                                @foreach ($user->products as $product)
                                    <div class="clm" style="--w-lg:6; --w-md:6; --w-xs:6">
                                        <div class="item-product btn-open-modal" data-resource="{{ $product }}"
                                            data-target="#modal-product">
                                            <div class="wrap-img img-100">
                                                <img src="{{ showImage($product->path) }}"
                                                    alt="{{ showImage($product->path) }}">
                                            </div>
                                            <div class="name-product">{{ $product->name }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal-overlayyy" id="modal-product">
        <div class="modal-content">
            <button type=button class="close-btn-modal">
                <svg width=64px height=64px viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M19.207 6.207a1 1 0 0 0-1.414-1.414L12 10.586 6.207 4.793a1 1 0 0 0-1.414 1.414L10.586 12l-5.793 5.793a1 1 0 1 0 1.414 1.414L12 13.414l5.793 5.793a1 1 0 0 0 1.414-1.414L13.414 12l5.793-5.793z"
                            fill="#000000"></path>
                    </g>
                </svg>
            </button>

            <div class="item-product">
                <div class="wrap-img img-100">
                    <img src="" alt="" id="show-image">
                </div>
                <div class="name-product" id="show-name"></div>
                <div class="des" id="show-description">

                </div>

                <div class="text-center">
                    <a href="" class="see-detail" target="_blank">Xem chi tiết</a>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/js/fancybox.min.js') }}"></script>
    <script src="{{ asset('global/js/toastr.js') }}"></script>


    <script>
        $(function() {
            @php
                $types = ['success', 'error', 'info', 'warning'];
            @endphp

            @foreach ($types as $type)
                @if (session()->has($type))
                    datgin.{{ $type }}(@json(session(key: $type)));
                    @break
                @endif
            @endforeach
        })

        document.addEventListener('click', function(e) {
            if (e.target.closest('.copy-link')) {
                e.preventDefault();

                const link = e.target.closest('.copy-link').dataset.link;

                navigator.clipboard.writeText(link).then(() => {
                    // Thông báo thành công
                    alert('✅ Đã sao chép liên kết: ' + link);
                }).catch(err => {
                    console.error('Lỗi copy link:', err);
                });
            }
        });

        document.querySelectorAll('.tab-wrapper').forEach(wrapper => {
            const buttons = wrapper.querySelectorAll('.tab-buttons button');
            const panes = wrapper.querySelectorAll('.tab-pane');

            buttons.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Bỏ active trong nhóm
                    buttons.forEach(b => b.classList.remove('active'));
                    panes.forEach(p => p.classList.remove('active'));

                    // Thêm active cho nút và tab tương ứng
                    btn.classList.add('active');
                    wrapper.querySelector(`#${btn.dataset.tab}`).classList.add('active');
                });
            });
        });

        const BASE_URL = '{{ config('app.url') }}'

        document.addEventListener("DOMContentLoaded", function() {
            const openButtons = document.querySelectorAll(".btn-open-modal");
            const modals = document.querySelectorAll(".modal-overlayyy");

            // Mở modal
            openButtons.forEach(button => {
                button.addEventListener("click", () => {
                    const target = button.getAttribute("data-target");
                    const modal = document.querySelector(target);

                    if (modal) {
                        // Lấy dữ liệu resource từ data-resource
                        const resource = JSON.parse(button.dataset.resource);

                        // Đổ dữ liệu ra giao diện
                        document.getElementById("show-image").src = BASE_URL + '/storage/' +
                            resource
                            .path ?? "";
                        document.getElementById("show-name").textContent = resource.name ?? "";
                        document.getElementById("show-description").textContent = resource
                            .description ?? "";

                        // Xử lý nút "Xem chi tiết"
                        const detailLink = modal.querySelector(".see-detail");
                        if (resource.link && resource.link.trim() !== "") {
                            detailLink.href = resource.link;
                            detailLink.style.display = "inline-block"; // hiện ra
                        } else {
                            detailLink.style.display = "none"; // ẩn đi
                        }

                        document.documentElement.classList.add("stop-scroll");
                        modal.style.display = "flex";
                    }
                });
            });

            // Đóng modal
            modals.forEach(modal => {
                const closeBtn = modal.querySelector(".close-btn-modal");

                // Đóng khi bấm nút X
                closeBtn.addEventListener("click", () => {
                    document.documentElement.classList.remove('stop-scroll')
                    modal.style.display = "none";
                });

                // Đóng khi bấm nền mờ
                modal.addEventListener("click", (e) => {
                    if (e.target === modal) {
                        document.documentElement.classList.remove('stop-scroll')
                        modal.style.display = "none";
                    }
                });
            });
        });
    </script>
</body>

</html>
