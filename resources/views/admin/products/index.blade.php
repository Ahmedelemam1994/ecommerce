@extends('admin.master')

@section('title', 'التصنيفات')

@section('content')
<div class="container mt-4">
    <h2>جميع التصنيفات</h2>
    <a href="{{ route('products.create') }}" class="btn btn-primary mb-3">إضافة تصنيف جديد</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
        <table class="table table-bordered">
        <thead>
            <tr>
                <th>الصورة</th>
                <th>الاسم</th>
                <th>السعر</th>
                <th>الحالة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    @if($product->getFirstMediaUrl('main_image'))
                        <img src="{{ $product->getFirstMediaUrl('main_image') }}" width="80">
                    @endif
                </td>
                <td>{{ $product->title }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->status ? 'مفعل' : 'غير مفعل' }}</td>
                <td>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">تعديل</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
