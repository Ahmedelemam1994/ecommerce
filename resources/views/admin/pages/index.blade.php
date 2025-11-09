@extends('admin.master')

@section('title', 'الصفحات')

@section('content')
<div class="container mt-4">
    <h2>جميع الصفحات</h2>
    <a href="{{ route('pages.create') }}" class="btn btn-primary mb-3">إضافة صفحة جديد</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pages as $page)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $page->title }}</td>
                <td>
                    <a href="{{ route('pages.edit', $page->id) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('pages.destroy', $page->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('هل أنت متأكد من حذف هذا الصفحة')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
