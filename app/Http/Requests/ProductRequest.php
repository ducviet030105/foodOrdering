<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // đã được chặn bởi middleware role:admin
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'ingredients' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'old_price' => ['nullable', 'integer', 'min:0', 'max:100000000', 'gte:price'],
            'stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'rating' => ['nullable', 'numeric', 'between:0,5'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục.',
            'category_id.exists' => 'Danh mục không tồn tại.',
            'name.required' => 'Vui lòng nhập tên món.',
            'price.required' => 'Vui lòng nhập giá bán.',
            'price.min' => 'Giá bán không được âm.',
            'old_price.gte' => 'Giá gốc phải lớn hơn hoặc bằng giá bán.',
            'stock.required' => 'Vui lòng nhập số lượng tồn kho.',
            'stock.min' => 'Tồn kho không được âm.',
            'image.image' => 'File tải lên phải là hình ảnh.',
            'image.mimes' => 'Ảnh chỉ nhận định dạng jpg, jpeg, png, webp.',
            'image.max' => 'Ảnh tối đa 2MB.',
        ];
    }
}
