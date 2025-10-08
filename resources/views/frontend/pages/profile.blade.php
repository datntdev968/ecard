<!DOCTYPE html>
<html>

<head>

    @include('backend.includes.seo')

    @include('backend.includes.style')

    @FilemanagerScript

    <style>
        body {
            background-color: #f5f5f5;
        }
    </style>
</head>

<body>
    <div id="loadingOverlay">
        <div id="loading"></div>
    </div>

    <div class="wrapper wrapper-content animated fadeInRight">
        <form id="myForm" method="post">

            @isset($user)
                @method('PUT')
            @endisset

            <div class="row">
                <div class="col-md-9">
                    <div class="ibox">
                        <div class="ibox-content">

                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs" id="userTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic"
                                        role="tab">Thông tin cơ bản</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="socials-tab" data-toggle="tab" href="#socials"
                                        role="tab">Socials</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="bio-tab" data-toggle="tab" href="#bio-tab-content"
                                        role="tab">Giới thiệu</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="images-tab" data-toggle="tab" href="#images"
                                        role="tab">Hình
                                        ảnh</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="video-tab" data-toggle="tab" href="#video"
                                        role="tab">Video</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="store-tab" data-toggle="tab" href="#store"
                                        role="tab">Cửa
                                        hàng</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="seo-tab" data-toggle="tab" href="#seo"
                                        role="tab">SEO</a>
                                </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content mt-3">
                                <!-- Thông tin cơ bản -->
                                <div class="tab-pane fade" id="basic" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label for="full_name" class="required">Họ tên</label>
                                            <input type="text" name="full_name" id="full_name" class="form-control"
                                                placeholder="Nhập họ tên..." value="{{ $user->full_name ?? '' }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="required">Email</label>
                                            <input type="email" name="email" id="email" class="form-control"
                                                placeholder="Nhập email..." value="{{ $user->email ?? '' }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="phone">Số điện thoại</label>
                                            <input type="text" name="phone" id="phone" class="form-control"
                                                placeholder="Nhập số điện thoại..." value="{{ $user->phone ?? '' }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password">Mật khẩu</label>
                                            <div class="input-group">
                                                <input type="password" name="password" id="password"
                                                    class="form-control" placeholder="••••••••">
                                                <span class="input-group-addon" style="cursor: pointer"
                                                    onclick="togglePassword('password', this)">
                                                    <i class="fa fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="password_confirmation">Nhập lại mật khẩu</label>
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation"
                                                    id="password_confirmation" class="form-control"
                                                    placeholder="••••••••">
                                                <span class="input-group-addon" style="cursor: pointer"
                                                    onclick="togglePassword('password_confirmation', this)">
                                                    <i class="fa fa-eye-slash"></i>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label for="bio">Nội dung</label>
                                            <textarea name="bio" id="bio" class="form-control ckeditor" rows="4" placeholder="Giới thiệu...">{!! $user->bio !!}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Socials -->
                                <div class="tab-pane fade" id="socials" role="tabpanel">
                                    <table class="table table-bordered" id="socials-table">
                                        <thead>
                                            <tr>
                                                <th>Ảnh</th>
                                                <th>Text</th>
                                                <th>URL</th>
                                                <th style="width:50px;">
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        id="add-social">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>

                                <!-- Giới thiệu -->
                                <div class="tab-pane fade" id="bio-tab-content" role="tabpanel">
                                    <div class="mb-3">
                                        <label for="introduce">Giới thiệu</label>
                                        <textarea name="introduce" id="introduce" class="form-control ckeditor" rows="4"
                                            placeholder="Giới thiệu ngắn về người dùng...">{!! $user->introduce ?? '' !!}</textarea>
                                    </div>
                                </div>

                                <!-- Hình ảnh -->
                                <div class="tab-pane fade" id="images" role="tabpanel">
                                    <div class="input-images"></div>
                                </div>

                                <!-- Video -->
                                <div class="tab-pane fade" id="video" role="tabpanel">
                                    <table class="table table-bordered" id="video-table">
                                        <thead>
                                            <tr>
                                                <th class="center-middle">Video URL</th>
                                                <th style="width:50px;">
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        id="add-video">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dòng mặc định sẽ được thêm bằng jQuery -->
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Cửa hàng -->
                                <div class="tab-pane fade" id="store" role="tabpanel">
                                    <div id="store-items"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-success btn-sm" id="add-store-item">
                                            <i class="fa fa-plus"></i> Thêm sản phẩm
                                        </button>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="seo" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <div class="square-wrapper">
                                                <img class="img-fluid img-thumbnail w-100" id="preview-favicon"
                                                    style="cursor: pointer"
                                                    src="{{ showImage($config->favicon ?? '') }}" alt=""
                                                    onclick="document.getElementById('favicon').click();">
                                            </div>

                                            <input type="file" name="favicon" id="favicon"
                                                class="form-control d-none" accept="image/*"
                                                onchange="previewImage(event, 'preview-favicon')">
                                        </div>

                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label for="title">Tiêu đề</label>
                                                    <input type="text" name="title" id="title"
                                                        class="form-control" placeholder="Nhập tiêu đề..."
                                                        value="{{ $config->title ?? '' }}">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="meta_title">Tiêu đề SEO</label>
                                                    <input type="meta_title" name="meta_title" id="meta_title"
                                                        class="form-control" placeholder="Nhập tiêu đề seo..."
                                                        value="{{ $config->meta_title ?? '' }}">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="meta_description">Mô tả SEO </label>
                                                    <textarea name="meta_description" id="meta_description" class="form-control" placeholder="Nhập mô tả seo...">{{ $config->meta_description ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="ibox">
                        <div class="ibox-title">
                            <h3 class="m-0">Xuất bản</h3>
                        </div>
                        <div class="ibox-content flex gap-2">
                            <button type="submit" class="btn btn-success w-50">
                                <i class="fa-solid fa-floppy-disk me-1"></i> Lưu thay đổi
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-default w-50">
                                <i class="fa fa-undo me-1"></i> Quay lại
                            </a>
                        </div>
                    </div>

                    <div class="ibox">
                        <div class="ibox-title">
                            <h3 class="m-0">Ảnh đại diện</h3>
                        </div>
                        <div class="ibox-content flex gap-2">
                            <div class="square-wrapper">
                                <img class="img-fluid img-thumbnail w-100" id="preview-avatar"
                                    style="cursor: pointer" src="{{ showImage($user->avatar ?? '') }}" alt=""
                                    onclick="document.getElementById('avatar').click();">
                            </div>

                            <input type="file" name="avatar" id="avatar" class="form-control d-none"
                                accept="image/*" onchange="previewImage(event, 'preview-avatar')">

                        </div>
                    </div>

                    <div class="ibox">
                        <div class="ibox-title">
                            <h3 class="m-0">Banner</h3>
                        </div>
                        <div class="ibox-content flex gap-2">
                            <div class="square-wrapper">
                                <img class="img-fluid img-thumbnail w-100" id="preview-banner"
                                    style="cursor: pointer" src="{{ showImage($user->banner ?? '') }}" alt=""
                                    onclick="document.getElementById('banner').click();">
                            </div>

                            <input type="file" name="banner" id="banner" class="form-control d-none"
                                accept="image/*" onchange="previewImage(event, 'preview-banner')">

                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    @include('backend.includes.script')

    <script>
        $(document).ready(function() {

            const socials = @json(isset($user) ? $socials : []);

            const videos = @json(isset($user) ? $videos : []);

            const products = @json(isset($user) ? $products : []);

            $.each(socials, function(_, item) {
                addSocialRow(item.path, item.text, item.url, item.id)
            })

            $.each(videos, function(_, item) {
                addVideoRow(item.link, item.id)
            })

            $.each(products, function(_, item) {
                addStoreItem(item.path, item.name, item.order, item.link, item.description, item.id)
            })

            function updateHRs() {
                $('#store-items .store-item hr').remove();
                $('#store-items .store-item').not(':last').append('<hr>');
            }

            let preloaded = @json($photos ?? []);

            $('.input-images').imageUploader({
                preloaded: preloaded,
                imagesInputName: 'photos',
                preloadedInputName: 'old',
                maxSize: 2 * 1024 * 1024,
                maxFiles: 10
            });

            $('#userTabs a:first').tab('show')

            $('#userTabs a').click(function(e) {
                e.preventDefault();

                $('.tab-pane').removeClass('show')
                $(this).tab('show');
            });

            function addSocialRow(img = '', text = '', url = '', key = null) {
                // Nếu key null → mới tạo key ngẫu nhiên
                if (key === null) {
                    key = generateKey(8); // 8 ký tự ngẫu nhiên
                }

                var row = `
                    <tr>
                        <td style="display: flex; align-items: center; justify-content: center; height: 80px;" class="center-middle">
                            <div class="image-wrapper"
                                style="width: 60px; height: 60px; border: 1px solid #ddd; border-radius: 8px;
                                overflow: hidden; display: flex; align-items: center; justify-content: center;
                                cursor: pointer; background-color: #f9f9f9;">
                                <img src="${img || '{{ asset('backend/images/default-image.jpg') }}'}"
                                    class="store-image"
                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            </div>
                            <input type="file" name="socials[${key}][path]" class="d-none store-file" accept="image/*">
                        </td>

                        <td class="center-middle">
                            <input type="text" name="socials[${key}][text]" class="form-control" value="${text}">
                        </td>
                        <td class="center-middle">
                            <input type="text" name="socials[${key}][url]" class="form-control" value="${url}">
                        </td>
                        <td class="text-center center-middle">
                            <button type="button" class="btn btn-danger btn-sm remove-social">
                                <i class="fa fa-minus"></i>
                            </button>
                        </td>
                    </tr>
                `;
                $('#socials-table tbody').append(row);
            }

            function addVideoRow(url = '', key = null) {
                if (key === null) {
                    key = generateKey(8); // 8 ký tự ngẫu nhiên
                }

                var row = `
                        <tr>
                            <td>
                                <input type="text" name="videos[${key}]" class="form-control" value="${url}" placeholder="Nhập URL video...">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm remove-video">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                $('#video-table tbody').append(row);
            }

            function addStoreItem(img = '', name = '', order = '', link = '', desc = '', key = null) {
                if (key === null) {
                    key = generateKey(8);
                }

                var html = `
                    <div class="store-item mb-3">
                        <div class="row align-items-center">

                            <!-- Ảnh -->
                            <div class="col-md-2 d-flex justify-content-center align-items-center" style="height:120px;">
                                <img src="${img || '{{ asset('backend/images/default-image.jpg') }}'}"
                                    class="img-fluid img-thumbnail store-image"
                                    style="cursor:pointer; max-height:100%; width:100%; object-fit:contain;">
                                <input type="file" name="products[${key}][path]" class="d-none store-file" accept="image/*">
                            </div>

                            <!-- Nội dung: tên, thứ tự, mô tả -->
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-10 mb-2">
                                        <input type="text" name="products[${key}][name]" class="form-control" placeholder="Tên sản phẩm" value="${name}">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <input type="number" name="products[${key}][order]" class="form-control" placeholder="Thứ tự" value="${order}">
                                    </div>
                                    <div class="col-md-12 mb-2">
                                        <input type="text" name="products[${key}][link]" class="form-control" placeholder="Đường link" value="${link}">
                                    </div>
                                    <div class="col-md-12">
                                        <textarea name="products[${key}][description]" class="form-control" placeholder="Mô tả" rows="2" style="resize: none;">${desc}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Nút xóa -->
                            <div class="col-md-1 d-flex justify-content-center align-items-center">
                                <button type="button" class="btn btn-danger btn-sm remove-store">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                `;
                $('#store-items').append(html);
                updateHRs();
            }


            $('#add-social').click(function() {
                addSocialRow();
            });

            $(document).on('click', '.remove-social', function() {
                $(this).closest('tr').remove();
            });

            $('#add-video').click(function() {
                addVideoRow();
            });

            $(document).on('click', '.remove-video', function() {
                $(this).closest('tr').remove();
            });

            $(document).on('click', '.store-image', function() {
                $(this).closest('.store-item').find('.store-file').click();
            });

            $(document).on('click', '.image-wrapper', function() {
                $(this).closest('td').find('.store-file').trigger('click');
            });

            $(document).on('change', '.store-file', function(e) {
                var file = e.target.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        // Tìm img gần nhất, dù trong .store-item hay .image-wrapper
                        $(this).closest('tr, .store-item').find('.store-image').attr('src', e.target
                            .result);
                    }.bind(this);
                    reader.readAsDataURL(file);
                }
            });


            // Thêm dòng
            $('#add-store-item').click(function() {
                addStoreItem();
            });

            // Xóa dòng
            $(document).on('click', '.remove-store', function() {
                $(this).closest('.store-item').remove();
                updateHRs();
            });

            // Thêm 1 dòng mặc định khi load trang
            // addSocialRow();
            // addVideoRow();
            // addStoreItem();

            const id = '{{ $user->id ?? null }}'

            const url = id ?
                '{{ route('admin.users.update', '__id__') }}'.replace('__id__', id) :
                '{{ route('admin.users.store') }}';

            submitForm('#myForm', function(response) {
                window.location.href = '{{ route('frontend.home') }}'
            }, url);
        });
    </script>

</body>

</html>
