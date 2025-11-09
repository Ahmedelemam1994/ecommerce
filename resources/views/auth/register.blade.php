@extends('auth.master')

@section('title', 'Register')

@section('content')
<div class="d-flex align-items-center justify-content-center bg-sl-primary ht-md-100v">

  <div class="login-wrapper wd-300 wd-xs-400 pd-25 pd-xs-40 bg-white">
    <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">starlight <span class="tx-info tx-normal">admin</span></div>
    <div class="tx-center mg-b-60">Create your account</div>

    <div class="form-group">
      <input type="text" class="form-control" name="name" id="name" placeholder="Enter your fullname">
    </div>

    <div class="form-group">
      <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email">
    </div>

    <div class="form-group">
      <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password">
    </div>

    <div class="form-group">
      <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Confirm your password">
    </div>

    <div class="form-group tx-12">
      By clicking the Sign Up button below, you agree to our privacy policy and terms of use.
    </div>

    <button type="submit" class="btn btn-info btn-block registerBtn">Sign Up</button>

    <div class="mg-t-40 tx-center">Already have an account? <a href="{{ route('login') }}" class="tx-info">Sign In</a></div>
  </div>
</div>
@endsection


@section('js')
<script>
$(document).ready(function() {

    $('.registerBtn').on('click', function(e) {
        e.preventDefault();

        let name = $('#name').val().trim();
        let email = $('#email').val().trim();
        let password = $('#password').val().trim();
        let confirm_password = $('#password_confirmation').val().trim();

        if (name === '' || email === '' || password === '' || confirm_password === '') {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'من فضلك املأ جميع الحقول.',
                confirmButtonText: 'حسناً'
            });
            return;
        }

        if (password !== confirm_password) {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'كلمة المرور غير متطابقة.'
            });
            return;
        }

        $.ajax({
            url: "{{ route('register') }}",
            method: 'POST',
            data: {
                name: name,
                email: email,
                password: password,
                password_confirmation: confirm_password,
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'جاري التسجيل...',
                    text: 'يرجى الانتظار قليلاً',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(response) {
                Swal.close();

                Swal.fire({
                    icon: 'success',
                    title: 'تم إنشاء الحساب بنجاح!',
                    text: 'سيتم تحويلك الآن...',
                    timer: 2000,
                    showConfirmButton: false
                });

                setTimeout(() => {
                    window.location.href = '/';
                }, 2000);
            },
            error: function(xhr) {
                Swal.close();

                let msg = 'حدث خطأ أثناء التسجيل، حاول مرة أخرى.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).join('\n');
                }

                Swal.fire({
                    icon: 'error',
                    title: 'خطأ في التسجيل',
                    text: msg
                });
            }
        });
    });

});
</script>
@endsection
