@extends('admin.master')

@section('title', 'إضافة صفحة')

@section('content')
<div class="container mt-4">
    <h2>إضافة صفحة جديدة</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان الصفحة</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        {{-- النوع --}}
        <div class="form-group mb-3">
            <label>نوع الصفحة <small class="text-muted">(مثل: about, privacy, terms)</small></label>
            <select name="type" class="form-control" required >
                <option value="about">من نحن</option>
                <option value="privacy">سياسة الخصوصية</option>
                <option value="terms">الأحكام والشروط</option>
            </select>
        </div>


        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة الصفحة (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        {{-- المحتوى --}}
        <div class="form-group mb-3">
            <label>محتوى الصفحة</label>
            <textarea name="content" class="form-control" rows="6">{{ old('content') }}</textarea>
        </div>

        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-success">💾 حفظ</button>
            <a href="{{ route('pages.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
