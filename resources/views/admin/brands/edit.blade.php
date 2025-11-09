@extends('admin.master')

@section('title', 'تعديل الماركه')

@section('content')
<div class="container mt-4">
    <h2>تعديل الماركه</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان الماركه</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $brand->title) }}" required>
        </div>

   

        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة الماركه (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">

            @if($brand->getFirstMediaUrl('brands'))
                <div class="mt-2">
                    <p>الصورة الحالية:</p>
                    <img src="{{ $brand->getFirstMediaUrl('brands') }}" alt="Page Image" width="200" class="rounded border">
                </div>
            @endif
        </div>


        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">🔄 تحديث</button>
            <a href="{{ route('brands.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
