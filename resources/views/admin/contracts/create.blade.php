@extends('admin.master')

@section('title', 'إضافةاتصل بنا')

@section('content')
<div class="container mt-4">
    <h2>إضافة اتصل بنا جديد</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contracts.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>المستخدم</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>الاسم الكامل</label>
            <input type="text" name="full_name" class="form-control">
        </div>
        <div class="form-group">
            <label>رقم الهوية</label>
            <input type="number" name="id_number" class="form-control">
        </div>
        <div class="form-group">
            <label>الموبايل</label>
            <input type="text" name="mobile" class="form-control">
        </div>
        <div class="form-group">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control"></textarea>
        </div>
        <div class="form-check">
            <input type="checkbox" name="status" class="form-check-input" value="1" checked>
            <label class="form-check-label">مفعل</label>
        </div>

        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('contracts.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
