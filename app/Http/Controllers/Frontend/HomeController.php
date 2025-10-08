<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function home(Request $request)
    {
        $uuid = $request->query('uuid');

        if (empty($uuid) && !Auth::guard('web')->check()) {
            return redirect()->route('frontend.login');
        }

        if (!empty($uuid)) {
            $user = User::with(['config', 'images', 'products', 'socials', 'videos'])
                ->where('uuid', $uuid)
                ->firstOrFail();
        } else {
            $user = Auth::guard('web')->user();
            if ($user) {
                $user->load(['config', 'images', 'products', 'socials', 'videos']);
            }
        }

        return view('frontend.pages.home', compact('user'));
    }

    public function profile()
    {
        $user = Auth::guard('web')->user();
        $user->load(['config', 'images', 'products', 'socials', 'videos']);

        $socials = collect($user->socials)->map(fn($item) => [
            ...$item->toArray(),
            'path' => showImage($item->path)
        ]);

        $videos = $user->videos ?? [];

        $photos = collect($user->images)->map(fn($item) => [
            'id' => $item->id,
            'src' => showImage($item->path),
        ]);

        $products = $user->products->map(fn($item) => [
            ...$item->toArray(),
            'path' => showImage($item->path)
        ]);

        $config = $user->config;

        return view('frontend.pages.profile', compact('user', 'socials', 'photos', 'videos', 'products', 'config'));
    }

    public function downloadVcf(User $user)
    {
        // ✅ Tạo nội dung file vCard (VCF)
        $vcard = "BEGIN:VCARD\n";
        $vcard .= "VERSION:3.0\n";
        $vcard .= "FN:{$user->name}\n"; // Tên đầy đủ
        if (!empty($user->phone)) {
            $vcard .= "TEL;TYPE=cell:{$user->phone}\n";
        }
        if (!empty($user->email)) {
            $vcard .= "EMAIL;TYPE=internet:{$user->email}\n";
        }
        if (!empty($user->company)) {
            $vcard .= "ORG:{$user->company}\n";
        }
        if (!empty($user->job_title)) {
            $vcard .= "TITLE:{$user->job_title}\n";
        }
        if (!empty($user->website)) {
            $vcard .= "URL:{$user->website}\n";
        }
        if (!empty($user->address)) {
            $vcard .= "ADR;TYPE=work:;;{$user->address};;;;\n";
        }
        if (!empty($user->avatar)) {
            // Nếu có ảnh đại diện, thêm base64 (tùy chọn)
            $path = public_path($user->avatar);
            if (file_exists($path)) {
                $photoData = base64_encode(file_get_contents($path));
                $vcard .= "PHOTO;ENCODING=b;TYPE=JPEG:{$photoData}\n";
            }
        }
        $vcard .= "END:VCARD\n";

        // ✅ Tên file tải về
        $filename = Str::slug($user->name) . '.vcf';

        // ✅ Trả về file để tải
        return response($vcard)
            ->header('Content-Type', 'text/vcard')
            ->header('Content-Disposition', "attachment; filename={$filename}");
    }

}
