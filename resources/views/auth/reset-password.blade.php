@extends('auth.master')

@section('title', 'Reset Password')

@section('content')
<div class="d-flex align-items-center justify-content-center bg-sl-primary ht-100v">
    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white">
        <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">
            starlight <span class="tx-info tx-normal">admin</span>
        </div>
        <div class="tx-center mg-b-60">Reset Your Password</div>

        <form id="resetPasswordForm">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ request('email') }}">

            <div class="form-group">
                <input type="password" id="password" name="password" class="form-control" placeholder="New Password">
            </div>
            <div class="form-group">
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm New Password">
            </div>

            <button type="submit" class="btn btn-info btn-block resetPasswordBtn">Reset Password</button>
        </form>

        <div class="mg-t-20 tx-center">
            <a href="{{ route('login') }}" class="tx-info">Back to Login</a>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    $('.resetPasswordBtn').on('click', function(e) {
        e.preventDefault();

        let password = $('#password').val().trim();
        let confirm_password = $('#password_confirmation').val().trim();
        let token = $('input[name="token"]').val();
        let email = $('input[name="email"]').val();

        if (password === '' || confirm_password === '') {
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
            url: "{{ route('password.update') }}",
            method: 'POST',
            data: {
                token: token,
                email: email,
                password: password,
                password_confirmation: confirm_password,
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'جاري تحديث كلمة المرور...',
                    text: 'يرجى الانتظار قليلاً',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(response) {
                Swal.close();

                Swal.fire({
                    icon: 'success',
                    title: 'تم تحديث كلمة المرور!',
                    text: 'يمكنك الآن تسجيل الدخول باستخدام كلمة المرور الجديدة.',
                    timer: 2000,
                    showConfirmButton: false
                });

                setTimeout(() => {
                    window.location.href = "{{ route('login') }}";
                }, 2000);
            },
            error: function(xhr) {
                Swal.close();

                let msg = 'حدث خطأ، حاول مرة أخرى.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).join('\n');
                }

                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: msg
                });
            }
        });
    });
});
</script>
@endsection
