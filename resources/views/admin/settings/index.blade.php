@extends('admin.master')

@section('title', 'تعديل الاعدادات')


@section('content')
<div class="sl-mainpanel">
  <nav class="breadcrumb sl-breadcrumb">
    <a class="breadcrumb-item" href="{{ url('admin/dashboard') }}">لوحة التحكم</a>
    <span class="breadcrumb-item active">إعدادات الموقع</span>
  </nav>

  <div class="sl-pagebody">
    <div class="sl-page-title">
      <h5>إعدادات الموقع</h5>
      <p>قم بتعديل معلومات الموقع هنا.</p>
    </div>

    <div class="card pd-20 pd-sm-40">
      <h6 class="card-body-title">نموذج الإعدادات</h6>
      @if($errors->any())
          <div class="alert alert-danger">
              <ul class="mb-0">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

     <form action="{{ route('settings.update', $setting->id ?? 1) }}" method="POST" enctype="multipart/form-data">
		@csrf
		@method('PUT')

        <div class="form-group">
          <label>اسم الموقع</label>
          <input type="text" name="site_name" class="form-control" value="{{ old('site_name', $setting->site_name) }}" placeholder="اسم الموقع">
        </div>

        <div class="form-group">
          <label>رقم الهاتف</label>
          <input type="text" name="phone" class="form-control" value="{{ old('phone', $setting->phone) }}" placeholder="رقم الهاتف">
        </div>

        <div class="form-group">
          <label>البريد الإلكتروني</label>
          <input type="email" name="email" class="form-control" value="{{ old('email', $setting->email) }}" placeholder="example@email.com">
        </div>

        <div class="form-group">
          <label>العنوان 1</label>
          <input type="text" name="address_1" class="form-control" value="{{ old('address_1', $setting->address_1) }}">
        </div>

        <div class="form-group">
          <label>العنوان 2</label>
          <input type="text" name="address_2" class="form-control" value="{{ old('address_2', $setting->address_2) }}">
        </div>

        <div class="form-group">
          <label>Facebook</label>
          <input type="text" name="facebook" class="form-control" value="{{ old('facebook', $setting->facebook) }}">
        </div>

        <div class="form-group">
          <label>Twitter</label>
          <input type="text" name="twitter" class="form-control" value="{{ old('twitter', $setting->twitter) }}">
        </div>

        <div class="form-group">
          <label>Instagram</label>
          <input type="text" name="instagram" class="form-control" value="{{ old('instagram', $setting->instagram) }}">
        </div>

        <div class="form-group">
          <label>LinkedIn</label>
          <input type="text" name="linkedin" class="form-control" value="{{ old('linkedin', $setting->linkedin) }}">
        </div>

        <div class="form-group">
          <label>Google Map Embed</label>
          <textarea name="map_embed" class="form-control" rows="3">{{ old('map_embed', $setting->map_embed) }}</textarea>
        </div>

		  {{-- رفع الصور --}}
        <div class="form-group">
            <label>شعار Light</label>
            <input type="file" name="logo_light" class="form-control">
            @if($setting->getFirstMediaUrl('logo_light'))
                <img src="{{ $setting->getFirstMediaUrl('logo_light') }}" width="100">
            @endif
        </div>

        <div class="form-group">
            <label>شعار Dark</label>
            <input type="file" name="logo_dark" class="form-control">
            @if($setting->getFirstMediaUrl('logo_dark'))
                <img src="{{ $setting->getFirstMediaUrl('logo_dark') }}" width="100">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">حفظ الإعدادات</button>
      </form>
    </div>
  </div>
</div>
@endsection
