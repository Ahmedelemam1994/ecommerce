<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $settings->site_name }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="{{ asset('web/assets/img/apple-icon.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('web/assets/img/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('web/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/templatemo.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/custom.css') }}">

    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="{{ asset('web/assets/css/fontawesome.min.css') }}">
<!--
    
TemplateMo 559 Zay Shop

https://templatemo.com/tm-559-zay-shop

-->
</head>

<body>

    <!-- Header -->
	@include('frontend.layout.header')
    <!-- end Header -->



	<!-- content -->
    @yield('content')
    <!-- end content -->
	 
    <!-- Footer -->
	@include('frontend.layout.footer')
    <!-- end Footer -->

 

    <!-- Start Script -->
    <script src="{{ asset('web/assets/js/jquery-1.11.0.min.js') }}"></script>
    <script src="{{ asset('web/assets/js/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{ asset('web/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('web/assets/js/templatemo.js') }}"></script>
    <script src="{{ asset('web/assets/js/custom.js') }}"></script>
    <!-- End Script -->

    
<script>
$(document).ready(function(){

    // تحديث قيمة الكمّية قبل الإرسال
    let quantity = 1;
    const valueDisplay = $('#var-value');
    const inputQuantity = $('#product-quanity');

    $('#btn-plus').click(function(e){
        e.preventDefault();
        quantity++;
        valueDisplay.text(quantity);
        inputQuantity.val(quantity);
    });

    $('#btn-minus').click(function(e){
        e.preventDefault();
        if(quantity > 1){
            quantity--;
            valueDisplay.text(quantity);
            inputQuantity.val(quantity);
        }
    });


    // حذف منتج من السلة
$('.btn-remove').click(function(e){
    e.preventDefault();

    let id = $(this).data('id'); // id المنتج

    $.post("/cart/remove/" + id, {
        _token: "{{ csrf_token() }}"
    }, function(res){
        if(res.success){
            // إزالة صف المنتج من الجدول
            $('#cart-item-' + id).remove();

            // تحديث عداد السلة في الهيدر
            $('.nav-icon .badge').text(res.cart_count);

            // تحديث الإجمالي لو حابب
            let total = 0;
            $('#cart-body tr').each(function(){
                total += parseFloat($(this).find('.item-total').text());
            });
            $('#cart-total').text(total);
        }
    });
});
$('.quantity-input').on('change', function(){
    let id = $(this).data('id');        // id المنتج
    let quantity = $(this).val();       // القيمة الجديدة

    $.post("/cart/update-quantity/" + id, {
        _token: "{{ csrf_token() }}",
        quantity: quantity
    }, function(res){
        if(res.success){
            // تحديث إجمالي كل منتج
            let price = parseFloat($('#cart-item-'+id+' td:nth-child(2)').text());
            $('#cart-item-'+id+' .item-total').text(price * quantity);

            // تحديث إجمالي السلة
            $('#cart-total').text(res.total);

            // تحديث عداد السلة في الهيدر
            $('.nav-icon .badge').text(res.cart_count).show();
        }
    });
});

    // AJAX Submit للفورم
    $('#add-to-cart-form').submit(function(e){
        e.preventDefault();

        const productId =  $(this).data('id');
        $.ajax({
            url: "/cart/add-ajax/" + productId,
            type: "POST",
            data: $(this).serialize(),
            success: function(res){
                if(res.success){
                    // تحديث عداد السلة في الهيدر
                    $('.nav-icon .badge').text(res.cart_count).show();

                    alert(res.message); // رسالة نجاح
                }
            },
            error: function(){
                alert('حدث خطأ، حاول مرة أخرى');
            }
        });
    });

    $('.btn-add-cart').click(function(e){
        e.preventDefault();

        let productId = $(this).data('id');

        // افتراضياً كمية 1 عند إضافة المنتج من الأيقونة
        $.ajax({
            url: "/cart/add-ajax/" + productId,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                "product-quanity": 1
            },
            success: function(res){
                if(res.success){
                    // تحديث عداد السلة في الهيدر
                    $('.nav-icon .badge').text(res.cart_count).show();

                    alert(res.message);
                }
            },
            error: function(){
                alert('حدث خطأ، حاول مرة أخرى');
            }
        });
    });

    $('#btn-checkout').click(function(e){
    e.preventDefault();

    // تنفيذ الطلب عبر AJAX
    $.post("{{ route('cart.checkout') }}", {
        _token: "{{ csrf_token() }}"
    }, function(res){
        if(res.success){
            // تنظيف السلة في الصفحة
            $('#cart-body').empty();
            $('#cart-total').text(0);
            $('.nav-icon .badge').text(0);
            alert(res.message);
            // window.location.href = res.redirect;
        } else {
            alert(res.message);
            if(res.redirect){
                // window.location.href = res.redirect; // لو السيرفر رجع رابط تسجيل الدخول
            }
        }
    });
});

});
</script>

</body>

</html>