<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function login()
    {

        return view('backend.pages.auth.login');

    }

    public function authenticate(LoginRequest $request)
    {

        $credentials = $request->validated();

        try {
            if (Auth::guard('admin')->attempt($credentials, $request->has('remember'))) {

                $user = Auth::guard('admin')->user();

                if (!$user->isAdmin()) {
                    Auth::guard('admin')->logout();
                    return errorResponse('Bạn không có quyền truy cập vào trang quan trị!', Response::HTTP_BAD_REQUEST);
                }

                $message = 'Đăng nhập thành công.';
                session()->flash('success', $message);
                $redirect = route('admin.dashboard');
                return response()->json(['message' => $message, 'redirect' => $redirect], Response::HTTP_OK);
            }

            return response()->json([
                'message' => 'Mật khẩu không chính xác'
            ], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json([
                'message' => 'Đã có lỗi xảy ra. Vui lòng thử lại sau!'
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerate();

        session()->flash('success', 'Đăng xuất thành công.');

        return redirect()->route('admin.login');
    }
}
