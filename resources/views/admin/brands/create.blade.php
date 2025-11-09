@extends('admin.master')

@section('title', 'إضافة الماركه')

@section('content')
<div class="container mt-4">
    <h2>إضافة الماركه جديدة</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- عنوان الصفحة --}}
        <div class="form-group mb-3">
            <label>عنوان الماركه</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>




        {{-- الصورة --}}
        <div class="form-group mb-3">
            <label>صورة الماركه (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>


        {{-- أزرار التحكم --}}
        <div class="mt-3">
            <button type="submit" class="btn btn-success">💾 حفظ</button>
            <a href="{{ route('brands.index') }}" class="btn btn-secondary">↩️ عودة</a>
        </div>
    </form>
</div>
@endsection
