@extends('admin.master')

@section('title', 'إضافة العارض')

@section('content')
<div class="container mt-4">
    <h2>إضافة العارض جديدة</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان العارض</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>




        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة العارض (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        {{-- المحتوى --}}
        <div class="form-group mb-3">
            <label>محتوى العارض</label>
            <textarea name="content" class="form-control" rows="6">{{ old('content') }}</textarea>
        </div>

        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-success">💾 حفظ</button>
            <a href="{{ route('sliders.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
