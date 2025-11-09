@extends('admin.master')

@section('title', 'تعديل المنتج')

@section('content')
<div class="container mt-4">
    <h2>تعديل المنتج: {{ $product->title }}</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>عنوان المنتج</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $product->title) }}" required>
        </div>

        <div class="form-group mb-3">
            <label>التصنيف</label>
            <select name="category_id" class="form-control">
                <option value="">اختر تصنيف</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>العلامة التجارية</label>
            <select name="brand_id" class="form-control">
                <option value="">اختر براند</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>السعر</label>
            <input type="number" name="price" step="0.01" class="form-control" 
                   value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="form-group mb-3">
            <label>الوصف</label>
            <textarea name="content" class="form-control" rows="5">{{ old('content', $product->content) }}</textarea>
        </div>

        <div class="form-group mb-3">
            <label>الصورة الرئيسية الحالية</label><br>
            @if($product->getFirstMediaUrl('main_image'))
                <img src="{{ $product->getFirstMediaUrl('main_image') }}" alt="Main Image" width="120" class="mb-2">
            @else
                <p class="text-muted">لا توجد صورة حالياً</p>
            @endif
            <input type="file" name="main_image" class="form-control" accept="image/*">
        </div>

        <div class="form-group mb-3">
            <label>معرض الصور الحالي</label><br>
            <div class="d-flex flex-wrap gap-2">
                @forelse($product->getMedia('gallery') as $media)
                    <div style="position: relative; display:inline-block;">
                        <img src="{{ $media->getUrl() }}" width="100" height="100" style="object-fit:cover;">
                    </div>
                @empty
                    <p class="text-muted">لا توجد صور في المعرض</p>
                @endforelse
            </div>

            <label class="mt-2">تحديث معرض الصور</label>
            <input type="file" name="gallery[]" multiple class="form-control" accept="image/*">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="status" value="1" class="form-check-input" {{ $product->status ? 'checked' : '' }}>
            <label class="form-check-label">مفعل</label>
        </div>

        <button type="submit" class="btn btn-success">💾 تحديث</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">↩️ عودة</a>
    </form>
</div>
@endsection
