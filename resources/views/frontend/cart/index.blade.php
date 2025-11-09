@extends('frontend.master')

@section('content')

<table class="table table-bordered">
    <thead>
        <tr>
            <th>المنتج</th>
            <th>السعر</th>
            <th>الكمية</th>
            <th>الإجمالي</th>
            <th>خيارات</th>
        </tr>
    </thead>
    <tbody id="cart-body">
        @php $total = 0; @endphp
        @foreach($cart as $id => $item)
            @php $total += $item['price'] * $item['quantity']; @endphp
            <tr id="cart-item-{{ $id }}">
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['price'] }}</td>
                <td>
                    <input type="number" min="1" class="quantity-input " data-id="{{ $id }}" value="{{ $item['quantity'] }}">
                </td>
                <td class="item-total">{{ $item['price'] * $item['quantity'] }}</td>
                <td>
                    <button class="btn btn-danger btn-remove" data-id="{{ $id }}">حذف</button>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<h4>الإجمالي: <span id="cart-total">{{ $total }}</span></h4>

@if(Auth::check() && Auth::user()->hasRole('user'))
    <button id="btn-checkout" class="btn btn-primary">تنفيذ الطلب</button>
@else
    <a href="{{ route('login') }}" class="btn btn-warning">سجل دخولك لتنفيذ الطلب</a>
@endif
@endsection