@extends('admin.master')

@section('title', 'تعديل العارض')

@section('content')
<div class="container mt-4">
    <h2>تعديل العارض</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان العارض</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $slider->title) }}" required>
        </div>

   

        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة العارض (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">

            @if($slider->getFirstMediaUrl('sliders'))
                <div class="mt-2">
                    <p>الصورة الحالية:</p>
                    <img src="{{ $slider->getFirstMediaUrl('sliders') }}" alt="Page Image" width="200" class="rounded border">
                </div>
            @endif
        </div>

        {{-- المحتوى --}}
        <div class="form-group mb-3">
            <label>محتوى العارض</label>
            <textarea name="content" class="form-control" rows="6">{{ old('content', $slider->content) }}</textarea>
        </div>

        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">🔄 تحديث</button>
            <a href="{{ route('sliders.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
