@extends('admin.master')

@section('title', 'إضافة تصنيف')

@section('content')
<div class="container mt-4">
    <h2>إضافة تصنيف جديد</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group mb-3">
            <label>اسم التصنيف</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group mb-3">
            <label>صورة التصنيف (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
