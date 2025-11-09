@extends('admin.master')

@section('title', 'العارض')

@section('content')
<div class="container mt-4">
    <h2>جميع العارض</h2>
    <a href="{{ route('sliders.create') }}" class="btn btn-primary mb-3">إضافة العارض جديد</a>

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
            @foreach($sliders as $slider)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $slider->title }}</td>
                <td>
                    <a href="{{ route('sliders.edit', $slider->id) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('sliders.destroy', $slider->id) }}" method="POST" style="display:inline-block;">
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
