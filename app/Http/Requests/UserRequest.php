<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('id') ?? null;

        return [
            'full_name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'phone' => 'required|regex:/^\+?[0-9]{9,15}$/|unique:users,phone,' . $id,
            'password' => ($id ? 'nullable' : 'required') . '|min:8|max:255|confirmed',
            'bio' => 'nullable',
            'socials' => 'nullable|array',
            'socials.*.path' => ($id ? 'nullable' : 'required'),
            'socials.*.text' => 'required|max:255',
            'socials.*.url' => 'nullable|url|max:255',
            'introduce' => 'nullable',
            'videos' => 'nullable|array',
            'videos.*' => 'url|max:255',
            'products' => 'nullable|array',
            'products.*.name' => 'required|max:255',
            'products.*.order' => 'nullable|integer',
            'products.*.link' => 'nullable|url|max:255',
            'products.*.description' => 'nullable|max:255',
            'products.*.path' => ($id ? 'nullable' : 'required') . '|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
            'title' => 'nullable|max:255',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable|max:255',
            'photos' => 'nullable|array',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
            'banner' => 'nullable|image|mimes:png,jpg,jpeg,gif,webp|max:2048',
        ];
    }

    public function messages()
    {
        return __('request.messages');
    }

    public function attributes(): array
    {
        $attributes = [
            'full_name' => 'Họ tên',
            'email' => 'Email',
            'phone' => 'Số điện thoại',
            'password' => 'Mật khẩu',
            'bio' => 'Nội dung',
            'introduce' => 'Giới thiệu',
            'title' => 'Tiêu đề',
            'meta_title' => 'Meta SEO',
            'meta_description' => 'Meta description',
            'avatar' => 'Ảnh đại diện',
            'banner' => 'Banner',
        ];

        // Socials
        if ($this->socials) {
            $i = 1; // dùng biến đếm
            foreach ($this->socials as $key => $value) {
                $attributes["socials.$key.svg"] = "Icon social thứ $i";
                $attributes["socials.$key.text"] = "Tên social thứ $i";
                $attributes["socials.$key.url"] = "URL social thứ $i";
                $i++;
            }
        }

        // Products
        if ($this->products) {
            $i = 1;
            foreach ($this->products as $key => $value) {
                $attributes["products.$key.name"] = "Tên sản phẩm thứ $i";
                $attributes["products.$key.order"] = "Thứ tự sản phẩm thứ $i";
                $attributes["products.$key.link"] = "Link sản phẩm thứ $i";
                $attributes["products.$key.description"] = "Mô tả sản phẩm thứ $i";
                $attributes["products.$key.path"] = "Ảnh sản phẩm thứ $i";
                $i++;
            }
        }

        // Videos
        if ($this->videos) {
            $i = 1;
            foreach ($this->videos as $key => $value) {
                $attributes["videos.$key"] = "Video thứ $i";
                $i++;
            }
        }

        return $attributes;
    }

}
