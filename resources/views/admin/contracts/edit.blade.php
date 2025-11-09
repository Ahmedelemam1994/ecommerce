@extends('admin.master')

@section('title', 'تعديل اتصل بنا')

@section('content')
<div class="container mt-4">
    <h2>تعديل اتصل بنا</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contracts.update', $contract->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label>المستخدم</label>
            <select name="user_id" class="form-control">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $contract->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-3">
            <label>الاسم الكامل</label>
            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $contract->full_name) }}">
        </div>

        <div class="form-group mb-3">
            <label>رقم الهوية</label>
            <input type="number" name="id_number" class="form-control" value="{{ old('id_number', $contract->id_number) }}">
        </div>

        <div class="form-group mb-3">
            <label>الموبايل</label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $contract->mobile) }}">
        </div>

        <div class="form-group mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control">{{ old('notes', $contract->notes) }}</textarea>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="status" class="form-check-input" value="1" {{ $contract->status ? 'checked' : '' }}>
            <label class="form-check-label">مفعل</label>
        </div>

        <button type="submit" class="btn btn-success">تحديث</button>
        <a href="{{ route('contracts.index') }}" class="btn btn-secondary">عودة</a>
    </form>
</div>
@endsection
