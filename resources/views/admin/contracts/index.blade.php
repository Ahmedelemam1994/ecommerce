@extends('admin.master')

@section('title', 'اتصال بنا')

@section('content')
<div class="container mt-4">
    <h2>جميع اتصل بنا</h2>
    <a href="{{ route('contracts.create') }}" class="btn btn-primary mb-3">إضافة اتصل بنا جديد</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الرابط المختصر</th>
                <th>العمليات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contracts as $contract)
            <tr>
                <td>{{ $contract->id }}</td>
                <td>{{ $contract->user->name ?? '-' }}</td>
                <td>{{ $contract->full_name }}</td>
                <td>{{ $contract->id_number }}</td>
                <td>{{ $contract->mobile }}</td>
                <td>{{ $contract->status ? 'مفعل' : 'غير مفعل' }}</td>
                <td>
                    <a href="{{ route('contracts.edit', $contract->id) }}" class="btn btn-warning btn-sm">تعديل</a>

                    <form action="{{ route('contracts.destroy', $contract->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('هل أنت متأكد من حذف  ')">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

