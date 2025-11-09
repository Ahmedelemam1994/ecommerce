@extends('auth.master')

@section('title', 'Forgot Password')

@section('content')
<div class="d-flex align-items-center justify-content-center bg-sl-primary ht-100v">
    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white">
        <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">
            starlight <span class="tx-info tx-normal">admin</span>
        </div>
        <div class="tx-center mg-b-60">Professional Admin Template Design</div>

        {{-- ✅ نموذج استعادة كلمة المرور --}}
        <form id="forgetPasswordForm">
            @csrf
            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <button type="submit" class="btn btn-info btn-block forgetPasswordBtn">
                Send Email Reset Link
            </button>
        </form>

        <div class="mg-t-60 tx-center">
            <a href="{{ route('login') }}" class="tx-info">Back to Login</a>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    $('#forgetPasswordForm').on('submit', function(e) {
        e.preventDefault(); // منع الإرسال التقليدي

        let email = $('input[name="email"]').val().trim();

        if (email === '') {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'من فضلك أدخل البريد الإلكتروني.',
                confirmButtonText: 'حسناً'
            });
            return;
        }

        $.ajax({
            url: "{{ route('forget.password.post') }}", // لازم تكون معرفة في web.php
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                email: email,
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'جاري الإرسال...',
                    text: 'يتم الآن التحقق من البريد الإلكتروني',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status === true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم إرسال الرابط!',
                        text: response.message ?? 'تم إرسال رابط استعادة كلمة المرور إلى بريدك الإلكتروني.',
                        confirmButtonText: 'تم'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: response.message ?? 'تعذر إرسال الرابط. تأكد من صحة البريد.'
                    });
                }
            },
            error: function(xhr) {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'حدث خطأ',
                    text: xhr.responseJSON?.message ?? 'يرجى المحاولة مرة أخرى لاحقاً.'
                });
            }
        });
    });
});
</script>
@endsection
