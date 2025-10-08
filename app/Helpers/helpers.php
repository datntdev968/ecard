<?php

use Illuminate\Filesystem\FilesystemAdapter;
use Intervention\Image\ImageManager;

if (!function_exists('showImage')) {
    function showImage($image)
    {
        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        if ($image && $storage->exists($image)) {
            return $storage->url($image);
        }

        return asset('backend/images/default-image.jpg');
    }
}

if (!function_exists('deleteImage')) {
    function deleteImage($path)
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}

if (!function_exists('errorResponse')) {
    function errorResponse(string $message, $code = 500, bool $isResponse = true)
    {
        $response = [
            'success' => false,
            'message' => $message,
            'code' => $code
        ];
        return $isResponse ? response()->json($response, $code) : $response;
    }
}

if (!function_exists('successResponse')) {
    function successResponse($message = 'call api successful', $data = null, $code = 200, bool $isToastr = true)
    {
        $response = ['success' => true, 'message' => $message, 'data' => $data, 'code' => $code];

        if ($isToastr)
            session()->flash('success', $message);

        return response()->json($response, $code);
    }
}

if (!function_exists('transaction')) {
    function transaction($callback, $onError = null)
    {
        DB::beginTransaction();
        try {
            $result = $callback();
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();

            if ($onError && is_callable($onError)) {
                $onError($e);
            }

            Log::error('Exception Details:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return errorResponse('Có lỗi xảy ra, vui lòng thử lại sau!');
        }
    }
}

if (!function_exists('uploadImages')) {
    function uploadImages(
        string $fileName,
        string $directory = 'uploads',
        $resize = false,
        $width = 150,
        $height = 150,
        $isArray = false,
        $quality = 80
    ) {
        $paths = [];

        $images = request()->file($fileName);

        if (!$images) {
            return $isArray ? [] : null;
        }

        // Nếu chỉ 1 file, gói vào mảng
        if (!is_array($images)) {
            $images = [$images];
        }

        $manager = new ImageManager(['driver' => 'gd']);
        $storagePath = storage_path('app/public/' . trim($directory, '/'));

        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0777, true);
        }

        foreach ($images as $key => $image) {
            if ($image instanceof \Illuminate\Http\UploadedFile) {
                $img = $manager->make($image->getRealPath());

                if ($resize) {
                    $img->resize($width, $height, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }

                $filename = time() . uniqid() . '.webp';

                \Illuminate\Support\Facades\Storage::disk('public')
                    ->put($directory . '/' . $filename, $img->encode('webp', $quality));

                $paths[$key] = $directory . '/' . $filename;
            }
        }

        return $isArray ? $paths : ($paths[0] ?? null);
    }
}

