<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function index()
    {
        $items = [
            ['title' => 'Danh sách tài khoản']
        ];

        return view('backend.pages.users.index', compact('items'));
    }

    public function create()
    {

        $items = [
            ['title' => 'Tài khoản', 'url' => route('admin.users.index')],
            ['title' => 'Tạo mới tài khoản']
        ];

        return view('backend.pages.users.form', compact('items'));
    }

    public function store(UserRequest $request)
    {
        $credentials = $request->validated();

        return transaction(function () use ($credentials, $request) {

            // 1️⃣ Upload avatar, banner, favicon nếu có
            $credentials['avatar'] = $request->hasFile('avatar') ? uploadImages('avatar') : null;
            $credentials['banner'] = $request->hasFile('banner') ? uploadImages('banner') : null;
            $credentials['favicon'] = $request->hasFile('favicon') ? uploadImages('favicon') : null;
            $credentials['uuid'] = (string) Str::orderedUuid();
            $credentials['plain_password'] = $credentials['password'];
            $credentials['password'] = Hash::make($credentials['password']);

            $user = User::create($credentials);

            $user->config()->create([
                'title' => $credentials['title'] ?? null,
                'meta_title' => $credentials['meta_seo'] ?? null,
                'meta_description' => $credentials['meta_description'] ?? null,
                'favicon' => $credentials['favicon'],
            ]);

            if ($request->hasFile('photos')) {
                $photos = uploadImages('photos', isArray: true);

                foreach ($photos as $photo) {
                    $user->images()->create(['path' => $photo]);
                }
            }

            if (!empty($credentials['socials'])) {
                foreach ($credentials['socials'] as $key => $social) {
                    $user->socials()->create([
                        'path' => uploadImages("socials.$key.path") ?? null,
                        'text' => $social['text'] ?? null,
                        'url' => $social['url'] ?? null,
                    ]);
                }
            }

            if (!empty($credentials['videos'])) {
                foreach ($credentials['videos'] as $key => $videoUrl) {
                    $user->videos()->create([
                        'link' => $videoUrl,
                    ]);
                }
            }

            if (!empty($credentials['products'])) {
                foreach ($credentials['products'] as $key => $product) {
                    $productPath = isset($product['path']) && $product['path'] instanceof \Illuminate\Http\UploadedFile
                        ? uploadImages("products.$key.path")
                        : null;

                    $user->products()->create([
                        'name' => $product['name'] ?? null,
                        'order' => $product['order'] ?? 0,
                        'link' => $product['link'] ?? null,
                        'description' => $product['description'] ?? null,
                        'path' => $productPath,
                    ]);
                }
            }

            return successResponse('Tạo mới tài khoản thành công');
        });
    }

    public function edit($id)
    {
        $user = User::query()->with(['config', 'images', 'products', 'socials', 'videos'])->findOrFail($id);

        $items = [
            ['title' => 'Tài khoản', 'url' => route('admin.users.index')],
            ['title' => "Chỉnh sửa tài khoản - $user->full_name"]
        ];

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

        return view('backend.pages.users.form', compact('user', 'items', 'socials', 'photos', 'videos', 'products', 'config'));
    }

    public function update(UserRequest $request, $id)
    {
        $credentials = $request->validated();

        return transaction(function () use ($credentials, $request, $id) {
            $user = User::query()
                ->with(['config', 'images', 'products', 'socials', 'videos'])
                ->findOrFail($id);

            $imagesToDelete = [];

            // --- Xử lý avatar / banner / favicon
            $this->handleAvatarBannerFavicon($user, $request, $credentials, $imagesToDelete);

            // --- Xử lý mật khẩu
            $this->handlePassword($credentials);

            // --- Cập nhật user chính & config SEO
            $this->updateUserAndConfig($user, $credentials);

            // --- Ảnh gallery (photos)
            $this->handleGalleryImages($user, $request, $imagesToDelete);

            // --- Mạng xã hội
            $this->handleSocials($user, $credentials, $imagesToDelete);

            // --- Video
            $this->handleVideos($user, $credentials);

            // --- Sản phẩm
            $this->handleProducts($user, $credentials, $imagesToDelete);

            // --- Xóa các file ảnh vật lý
            foreach ($imagesToDelete as $image) {
                deleteImage($image);
            }

            return successResponse('Cập nhật tài khoản thành công');
        });
    }

    private function handleAvatarBannerFavicon($user, $request, &$credentials, array &$imagesToDelete)
    {
        if ($request->hasFile('avatar')) {
            $credentials['avatar'] = uploadImages('avatar');
            $imagesToDelete[] = $user->avatar;
        }

        if ($request->hasFile('banner')) {
            $credentials['banner'] = uploadImages('banner');
            $imagesToDelete[] = $user->banner;
        }

        if ($request->hasFile('favicon')) {
            $credentials['favicon'] = uploadImages('favicon');
            $imagesToDelete[] = optional($user->config)->favicon;
        } else {
            $credentials['favicon'] = optional($user->config)->favicon;
        }
    }

    private function handlePassword(array &$credentials)
    {
        if (!empty($credentials['password'])) {
            $credentials['plain_password'] = $credentials['password'];
            $credentials['password'] = Hash::make($credentials['password']);
        } else {
            unset($credentials['password']);
        }
    }

    private function updateUserAndConfig($user, array $credentials)
    {
        $user->update($credentials);

        $user->config()->updateOrCreate([], [
            'title' => $credentials['title'] ?? null,
            'meta_title' => $credentials['meta_seo'] ?? null,
            'meta_description' => $credentials['meta_description'] ?? null,
            'favicon' => $credentials['favicon'] ?? null,
        ]);
    }

    private function handleGalleryImages($user, $request, array &$imagesToDelete)
    {
        $pluckImageIds = $user->images()->pluck('id')->toArray();
        $toDelete = array_diff($pluckImageIds, $request->old ?? []);

        if (!empty($toDelete)) {
            $photos = $user->images()->whereIn('id', $toDelete)->get();
            foreach ($photos as $photo) {
                $imagesToDelete[] = $photo->path;
                $photo->delete();
            }
        }

        if ($request->hasFile('photos')) {
            $photos = uploadImages('photos', isArray: true);
            foreach ($photos as $photo) {
                $user->images()->create(['path' => $photo]);
            }
        }
    }

    private function handleSocials($user, array $credentials, array &$imagesToDelete)
    {
        $socialsData = $credentials['socials'] ?? [];
        $existingSocials = $user->socials;
        $existingIds = $existingSocials->pluck('id')->toArray();

        // ID từ request (chỉ lấy key là số)
        $requestIds = collect($socialsData)
            ->keys()
            ->filter(fn($key) => is_numeric($key))
            ->map(fn($key) => (int) $key)
            ->toArray();

        // Xóa các social không còn trong request
        $toDelete = array_diff($existingIds, $requestIds);
        if ($toDelete) {
            $deleted = $user->socials()->whereIn('id', $toDelete)->get();
            foreach ($deleted as $social) {
                if ($social->path)
                    $imagesToDelete[] = $social->path;
            }
            $user->socials()->whereIn('id', $toDelete)->delete();
        }

        // Thêm mới / cập nhật
        foreach ($socialsData as $key => $social) {
            $isNew = !is_numeric($key);
            $isExisting = is_numeric($key);

            $socialPath = $social['path'] ?? null;
            $oldPath = null;

            if ($isExisting) {
                $model = $existingSocials->firstWhere('id', (int) $key);
                $oldPath = $model?->path;
            }

            if (isset($social['path']) && $social['path'] instanceof \Illuminate\Http\UploadedFile) {
                $socialPath = uploadImages("socials.$key.path");
                if ($oldPath)
                    $imagesToDelete[] = $oldPath;
            } else {
                $socialPath = $oldPath;
            }

            $data = [
                'path' => $socialPath,
                'text' => $social['text'] ?? null,
                'url' => $social['url'] ?? null,
            ];

            if ($isNew) {
                $user->socials()->create($data);
            } elseif ($isExisting) {
                $user->socials()->where('id', (int) $key)->update($data);
            }
        }
    }

    private function handleVideos($user, array $credentials)
    {
        $user->videos()->delete();

        if (!empty($credentials['videos'])) {
            foreach ($credentials['videos'] as $videoUrl) {
                $user->videos()->create(['link' => $videoUrl]);
            }
        }
    }

    private function handleProducts($user, array $credentials, array &$imagesToDelete)
    {
        $productsData = $credentials['products'] ?? [];
        $existingProducts = $user->products;
        $existingIds = $existingProducts->pluck('id')->toArray();

        $requestIds = collect($productsData)
            ->keys()
            ->filter(fn($key) => is_numeric($key))
            ->map(fn($key) => (int) $key)
            ->toArray();

        $toDelete = array_diff($existingIds, $requestIds);
        if ($toDelete) {
            $deleted = $user->products()->whereIn('id', $toDelete)->get();
            foreach ($deleted as $product) {
                if ($product->path)
                    $imagesToDelete[] = $product->path;
            }
            $user->products()->whereIn('id', $toDelete)->delete();
        }

        foreach ($productsData as $key => $product) {
            $isNew = !is_numeric($key);
            $isExisting = is_numeric($key);

            $path = $product['path'] ?? null;
            $oldPath = null;

            if ($isExisting) {
                $model = $existingProducts->firstWhere('id', (int) $key);
                $oldPath = $model?->path;
            }

            if (isset($product['path']) && $product['path'] instanceof \Illuminate\Http\UploadedFile) {
                $path = uploadImages("products.$key.path");
                if ($oldPath)
                    $imagesToDelete[] = $oldPath;
            } else {
                $path = $oldPath;
            }

            $data = [
                'name' => $product['name'] ?? null,
                'order' => $product['order'] ?? 0,
                'link' => $product['link'] ?? null,
                'description' => $product['description'] ?? null,
                'path' => $path,
            ];

            if ($isNew) {
                $user->products()->create($data);
            } elseif ($isExisting) {
                $user->products()->where('id', (int) $key)->update($data);
            }
        }
    }

    public function ajaxList(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {

            $searchText = $request->searchText;

            $users = User::query()
                ->where('is_admin', false)
                ->when(!empty($searchText), function ($q) use ($searchText) {
                    $q->where('email', 'like', "%{$searchText}%");
                })
                ->latest()
                ->paginate(10);

            $html = view('backend.pages.users.table', compact('users'))->render();

            return response()->json([
                'html' => $html,
            ], Response::HTTP_OK);
        }

        abort(404);
    }

    public function destroy($id)
    {

        $user = User::query()->where('is_admin', false)->findOrFail($id);

        $user->delete();

        return response()->json([
            'message' => 'Xóa tài khoản thành công.'
        ], Response::HTTP_OK);
    }

    public function multipleDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        // Xóa tất cả user có id trong danh sách (bỏ qua admin)
        $deletedCount = User::query()->whereIn('id', $ids)
            ->where('is_admin', false)
            ->delete();

        return response()->json([
            'message' => "Đã xóa {$deletedCount} tài khoản thành công."
        ], 200);
    }

}
