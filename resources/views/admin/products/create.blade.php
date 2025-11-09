@extends('admin.master')

@section('title', 'إضافة منتج')

@section('content')
<div class="container mt-4">
    <h2>إضافة منتج جديد</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label>عنوان المنتج</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>التصنيف</label>
            <select name="category_id" class="form-control">
                <option value="">اختر تصنيف</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>العلامة التجارية</label>
            <select name="brand_id" class="form-control">
                <option value="">اختر براند</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}">{{ $brand->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>السعر</label>
            <input type="number" name="price" step="0.01" class="form-control" required>
        </div>

        <div class="form-group mb-3">
            <label>الوصف</label>
            <textarea name="content" class="form-control" rows="5"></textarea>
        </div>

        <div class="form-group mb-3">
            <label>الصورة الرئيسية</label>
            <input type="file" name="main_image" class="form-control" accept="image/*">
        </div>

        <div class="form-group mb-3">
            <label>معرض الصور</label>
            <input type="file" name="gallery[]" multiple class="form-control" accept="image/*">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="status" value="1" class="form-check-input" checked>
            <label class="form-check-label">مفعل</label>
        </div>

        <button type="submit" class="btn btn-success">💾 حفظ</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">↩️ عودة</a>
    </form>
</div>
@endsection
