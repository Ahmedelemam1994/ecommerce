@extends('admin.master')

@section('title', 'تعديل الصفحة')

@section('content')
<div class="container mt-4">
    <h2>تعديل الصفحة</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان الصفحة</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $page->title) }}" required>
        </div>

        {{-- النوع --}}
        <div class="form-group mb-3">
            <label>نوع الصفحة</label>
            <select name="type" class="form-control" required>
                <option value="about" {{ $page->type == 'about' ? 'selected' : '' }}>من نحن</option>
                <option value="privacy" {{ $page->type == 'privacy' ? 'selected' : '' }}>سياسة الخصوصية</option>
                <option value="terms" {{ $page->type == 'terms' ? 'selected' : '' }}>الأحكام والشروط</option>
            </select>
        </div>

        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة الصفحة (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">

            @if($page->getFirstMediaUrl('pages'))
                <div class="mt-2">
                    <p>الصورة الحالية:</p>
                    <img src="{{ $page->getFirstMediaUrl('pages') }}" alt="Page Image" width="200" class="rounded border">
                </div>
            @endif
        </div>

        {{-- المحتوى --}}
        <div class="form-group mb-3">
            <label>محتوى الصفحة</label>
            <textarea name="content" class="form-control" rows="6">{{ old('content', $page->content) }}</textarea>
        </div>

        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">🔄 تحديث</button>
            <a href="{{ route('pages.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
