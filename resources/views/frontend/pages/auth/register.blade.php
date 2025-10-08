<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Đăng ký tài khoản</title>

    <link rel="stylesheet" href="{{ asset('global/css/font-awesome.css') }}">

    <link rel="stylesheet" href="{{ asset('global/css/toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('global/css/loading.css') }}">

    <style>
        .content {
            display: flex;
            justify-content: center;
        }

        .form-login {
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
            margin: 40px auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .header p {
            color: #666;
            font-size: 16px;
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .required {
            color: #e74c3c;
        }

        .input-with-icon {
            position: relative;
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 16px;
            background: #fff;
            transition: border-color 0.3s ease;
        }

        .input-with-icon:focus-within {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .input-with-icon svg {
            margin-right: 12px;
            color: #666;
            flex-shrink: 0;
        }

        .input-with-icon input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 14px;
            color: #333;
            background: transparent;
        }

        .input-with-icon input::placeholder {
            color: #999;
        }

        .toggle-password-eye {
            cursor: pointer;
            margin-left: 8px;
            color: #666;
            transition: color 0.3s ease;
        }

        .toggle-password-eye:hover {
            color: #007bff;
        }

        .d-none {
            display: none !important;
        }

        .error {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            background: #1aace3;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px 20px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #0056b3 0%, #004494 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }

        .form-footer {
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        .form-footer a {
            color: #007bff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .form-footer a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
    </style>
</head>

<body>

    <div id="loadingOverlay">
        <div id="loading"></div>
    </div>

    <section class="form-login-section">
        <div class="ctnr">
            <div class="content">
                <div class="form-login">
                    <div class="header">
                        <h1>Đăng ký tài khoản</h1>
                        <p>Vui lòng nhập đầy đủ thông tin để đăng ký tài khoản</p>
                    </div>

                    <form method="POST" id="myForm">
                        <div class="form-group">
                            <label for="username">Tài khoản <span class="required">*</span></label>
                            <div class="input-with-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width=20 height=20 viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                        fill="currentColor" />
                                    <path
                                        d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V20Z"
                                        fill="currentColor" />
                                </svg>
                                <input type="text" name="full_name" placeholder="Nhập tên..." value=""
                                    required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="username">Email <span class="required">*</span></label>
                            <div class="input-with-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width=20 height=20 viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                        fill="currentColor" />
                                    <path
                                        d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V20Z"
                                        fill="currentColor" />
                                </svg>
                                <input type="email" name="email" placeholder="Nhập email..." value=""
                                    required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="username">Số điện thoại <span class="required">*</span></label>
                            <div class="input-with-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width=20 height=20 viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                        fill="currentColor" />
                                    <path
                                        d="M4 20C4 16.6863 6.68629 14 10 14H14C17.3137 14 20 16.6863 20 20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V20Z"
                                        fill="currentColor" />
                                </svg>
                                <input type="phone" name="phone" placeholder="Nhập số điện thoại..." value=""
                                    required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Mật Khẩu <span class="required">*</span></label>
                            <div class="input-with-icon">
                                <svg height=20 viewBox="-64 0 512 512" width=20 xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0">
                                    </path>
                                    <path
                                        d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0">
                                    </path>
                                </svg>
                                <input type=password name=password class="password-input" placeholder="Nhập mật khẩu"
                                    required>

                                <!-- Icon con mắt (hiện mật khẩu) -->
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    class="toggle-password-eye show-eye" height=20>
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M15.0007 12C15.0007 13.6569 13.6576 15 12.0007 15C10.3439 15 9.00073 13.6569 9.00073 12C9.00073 10.3431 10.3439 9 12.0007 9C13.6576 9 15.0007 10.3431 15.0007 12Z"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path
                                            d="M12.0012 5C7.52354 5 3.73326 7.94288 2.45898 12C3.73324 16.0571 7.52354 19 12.0012 19C16.4788 19 20.2691 16.0571 21.5434 12C20.2691 7.94291 16.4788 5 12.0012 5Z"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>

                                <!-- Icon con mắt gạch (ẩn mật khẩu) -->
                                <svg height=20 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    class="toggle-password-eye hide-eye d-none">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M2.99902 3L20.999 21M9.8433 9.91364C9.32066 10.4536 8.99902 11.1892 8.99902 12C8.99902 13.6569 10.3422 15 11.999 15C12.8215 15 13.5667 14.669 14.1086 14.133M6.49902 6.64715C4.59972 7.90034 3.15305 9.78394 2.45703 12C3.73128 16.0571 7.52159 19 11.9992 19C13.9881 19 15.8414 18.4194 17.3988 17.4184M10.999 5.04939C11.328 5.01673 11.6617 5 11.9992 5C16.4769 5 20.2672 7.94291 21.5414 12C21.2607 12.894 20.8577 13.7338 20.3522 14.5"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Xác nhận mật khẩu <span class="required">*</span></label>
                            <div class="input-with-icon">
                                <svg height=20 viewBox="-64 0 512 512" width=20 xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="m336 512h-288c-26.453125 0-48-21.523438-48-48v-224c0-26.476562 21.546875-48 48-48h288c26.453125 0 48 21.523438 48 48v224c0 26.476562-21.546875 48-48 48zm-288-288c-8.8125 0-16 7.167969-16 16v224c0 8.832031 7.1875 16 16 16h288c8.8125 0 16-7.167969 16-16v-224c0-8.832031-7.1875-16-16-16zm0 0">
                                    </path>
                                    <path
                                        d="m304 224c-8.832031 0-16-7.167969-16-16v-80c0-52.929688-43.070312-96-96-96s-96 43.070312-96 96v80c0 8.832031-7.167969 16-16 16s-16-7.167969-16-16v-80c0-70.59375 57.40625-128 128-128s128 57.40625 128 128v80c0 8.832031-7.167969 16-16 16zm0 0">
                                    </path>
                                </svg>
                                
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="password-input" placeholder="Nhập mật khẩu" required>

                                <!-- Icon con mắt (hiện mật khẩu) -->
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    class="toggle-password-eye show-eye" height=20>
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M15.0007 12C15.0007 13.6569 13.6576 15 12.0007 15C10.3439 15 9.00073 13.6569 9.00073 12C9.00073 10.3431 10.3439 9 12.0007 9C13.6576 9 15.0007 10.3431 15.0007 12Z"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <path
                                            d="M12.0012 5C7.52354 5 3.73326 7.94288 2.45898 12C3.73324 16.0571 7.52354 19 12.0012 19C16.4788 19 20.2691 16.0571 21.5434 12C20.2691 7.94291 16.4788 5 12.0012 5Z"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>

                                <!-- Icon con mắt gạch (ẩn mật khẩu) -->
                                <svg height=20 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                    class="toggle-password-eye hide-eye d-none">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M2.99902 3L20.999 21M9.8433 9.91364C9.32066 10.4536 8.99902 11.1892 8.99902 12C8.99902 13.6569 10.3422 15 11.999 15C12.8215 15 13.5667 14.669 14.1086 14.133M6.49902 6.64715C4.59972 7.90034 3.15305 9.78394 2.45703 12C3.73128 16.0571 7.52159 19 11.9992 19C13.9881 19 15.8414 18.4194 17.3988 17.4184M10.999 5.04939C11.328 5.01673 11.6617 5 11.9992 5C16.4769 5 20.2672 7.94291 21.5414 12C21.2607 12.894 20.8577 13.7338 20.3522 14.5"
                                            stroke="#000000" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>

                        <button type=submit class="submit-btn">Đăng ký</button>

                        <div class="form-footer" style="text-align: center; font-size: 14px; margin-top: 20px;">
                            <p>
                                Bạn chưa có tài khoản?
                                <a href="{{ route('frontend.login') }}"
                                    style="color: #007bff; text-decoration: none;">
                                    Đăng ký
                                </a>
                            </p>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>


    <script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('global/js/toastr.js') }}"></script>

    <script>
        $(function() {
            $('#myForm').on('submit', function(e) {
                e.preventDefault();

                const formData = $(this).serializeArray();

                $.ajax({
                    url: '{{ route('frontend.register.store') }}',
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    beforeSend: () => {
                        $("#loadingOverlay").show();
                    },
                    success: (res) => {

                        window.location.href = res.data
                    },
                    error: (xhr) => {
                        datgin.error(xhr.responseJSON?.message ||
                            'Đã có lỗi xảy ra. Vui lòng thử lại sau!')
                    },
                    complete: function() {
                        $("#loadingOverlay").hide();
                    },
                })

            })
        })
    </script>
</body>

</html>
