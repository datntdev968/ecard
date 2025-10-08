<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login()
    {
        return view('frontend.pages.auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate(
            [
                'email' => 'required|email|max:255|exists:users,email',
                'password' => 'required|min:8'
            ],
            __('request.messages'),
            [
                'email' => 'Email',
                'password' => 'Mật khẩu'
            ]
        );

        if (Auth::guard('web')->attempt($credentials)) {

            $redirect = route('frontend.home');

            return successResponse('Đăng nhập thành công.', $redirect);

        }

        return errorResponse('Mật khẩu không chính xác.', 400);
    }

    public function register()
    {
        return view('frontend.pages.auth.register');
    }

    public function storeRegister(Request $request)
    {
        $data = $request->validate(
            [
                'full_name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'phone' => [
                    'nullable',
                    'string',
                    'max:20',
                    'unique:users,phone',
                    'regex:/^(0|\+84)(\d{9,10})$/'
                ],
                'password' => 'required|string|min:8|confirmed',
            ],
            __('request.messages'),
            [
                'full_name' => 'Họ tên',
                'email' => 'Email',
                'password' => 'Mật khẩu',
            ]
        );

        // Tạo người dùng mới
        $user = User::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'uuid' => (string) Str::orderedUuid()
        ]);

        // Tự động đăng nhập sau khi đăng ký
        Auth::guard('web')->login($user);

        $redirect = route('frontend.home');

        return successResponse('Đăng ký thành công.', $redirect);
    }
}
