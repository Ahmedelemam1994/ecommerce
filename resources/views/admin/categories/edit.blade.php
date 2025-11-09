@extends('admin.master')

@section('title', 'تعديل تصنيف')

@section('content')
<div class="container mt-4">
    <h2>تعديل التصنيف</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label>اسم التصنيف</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $category->title) }}" required>
        </div>


        <div class="form-group mb-3">
            <label>صورة التصنيف (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">

            @if($category->getFirstMediaUrl('categories'))
                <div class="mt-2">
                    <p>الصورة الحالية:</p>
                    <img src="{{ $category->getFirstMediaUrl('categories') }}" alt="Page Image" width="200" class="rounded border">
                </div>
            @endif
        </div>


        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
