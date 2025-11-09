  @extends('auth.master')

  @section('title', 'login')

  @section('content')
        <div class="d-flex align-items-center justify-content-center bg-sl-primary ht-100v">
            <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white">
                <div class="signin-logo tx-center tx-24 tx-bold tx-inverse">
                    starlight <span class="tx-info tx-normal">admin</span>
                </div>
                <div class="tx-center mg-b-60">Professional Admin Template Design</div>

                {{-- ✅ نضيف الفورم الخاصة بـ Laravel --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf {{-- ✅ حماية ضد CSRF --}}

                    <div class="form-group">
                        <input type="text" name="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        <a href="{{ route('forget.password') }}" class="tx-info tx-12 d-block mg-t-10">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-info btn-block loginBtn">Sign In</button>
                </form>

                <div class="mg-t-60 tx-center">
                    Not yet a member?
                    <a href="{{ route('register') }}" class="tx-info">Sign Up</a>
                </div>
            </div>
        </div>
@endsection
@section('js')
<script>
$(document).ready(function() {

    $('.loginBtn').on('click', function(e) {
        e.preventDefault(); // منع إرسال الفورم بالطريقة التقليدية

        let email = $('input[name="email"]').val().trim();
        let password = $('input[name="password"]').val().trim();

        // ✅ التحقق من الحقول
        if (email === '' || password === '') {
            Swal.fire({
                icon: 'warning',
                title: 'تنبيه',
                text: 'من فضلك أدخل البريد الإلكتروني وكلمة المرور.',
                confirmButtonText: 'حسناً'
            });
            return;
        }

        // 🚀 إرسال البيانات عبر AJAX
        $.ajax({
            url: "{{ route('login.post') }}", // مسار Laravel
            method: 'POST',
            data: {
                email: email,
                password: password,
            },
            beforeSend: function() {
                Swal.fire({
                    title: 'جاري التحقق...',
                    text: 'يرجى الانتظار قليلاً',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            },
            success: function(response) {
                Swal.close();

                if (response.status === true) {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم تسجيل الدخول بنجاح!',
                        text: 'سيتم تحويلك الآن...',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        // التحويل حسب نوع المستخدم
                        if (response.role === 'admin') {
                            window.location.href = '/dashboard';
                        } else {
                            window.location.href = '/';
                        }
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'خطأ',
                        text: response.message ?? 'بيانات الدخول غير صحيحة.'
                    });
                }
            },
            error: function(xhr) {
                Swal.close();
                let msg = 'حدث خطأ غير متوقع، حاول مرة أخرى.';

                if (xhr.responseJSON?.message) {
                    msg = xhr.responseJSON.message;
                }

                Swal.fire({
                    icon: 'error',
                    title: 'خطأ في الاتصال',
                    text: msg
                });
            }
        });
    });

});
</script>

@endsection
