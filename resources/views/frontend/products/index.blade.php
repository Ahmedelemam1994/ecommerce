@extends('frontend.master')

@section('content')
    <!-- Start Content -->
    <div class="container py-5">
        <div class="row">

            <div class="col-lg-3">
                <h1 class="h2 pb-4">Products</h1>
                <ul class="list-unstyled templatemo-accordion">
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                            Categories
                            <i class="fa fa-fw fa-chevron-circle-down mt-1"></i>
                        </a>
                        <ul class="collapse show list-unstyled pl-3">
                            @foreach($categories as $index => $category)
                            <li><a class="text-decoration-none" href="{{ route('web.products.index', ['category' => $category->id]) }}">{{$category->title}}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                            Brands
                            <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                        </a>
                        <ul id="collapseTwo" class="collapse list-unstyled pl-3">
                            @foreach($brands as $index => $brand)
                            <li><a class="text-decoration-none" href="{{ route('web.products.index', ['brand' => $brand->id]) }}">{{$brand->title}}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="pb-3">
                        <a class="collapsed d-flex justify-content-between h3 text-decoration-none" href="#">
                            Last Products
                            <i class="pull-right fa fa-fw fa-chevron-circle-down mt-1"></i>
                        </a>
                        <ul id="collapseThree" class="collapse list-unstyled pl-3">
                            @foreach($footerProducts as $index => $product)
                            <li><a class="text-decoration-none" href="{{ route('web.products.details', ['product' => $product->id]) }}">{{$product->title}}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>

            <div class="col-lg-9">
                <!-- <div class="row">
                    <div class="col-md-6">
                        <ul class="list-inline shop-top-menu pb-3 pt-1">
                            <li class="list-inline-item">
                                <a class="h3 text-dark text-decoration-none mr-3" href="#">All</a>
                            </li>
                            <li class="list-inline-item">
                                <a class="h3 text-dark text-decoration-none mr-3" href="#">Men's</a>
                            </li>
                            <li class="list-inline-item">
                                <a class="h3 text-dark text-decoration-none" href="#">Women's</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-6 pb-4">
                        <div class="d-flex">
                            <select class="form-control">
                                <option>Featured</option>
                                <option>A to Z</option>
                                <option>Item</option>
                            </select>
                        </div>
                    </div>
                </div> -->
               <div class="row">
                    @forelse($products as $product)
                        <div class="col-md-4">
                            <div class="card mb-4 product-wap rounded-0">
                                <div class="card rounded-0">
                                    <img class="card-img rounded-0 img-fluid" 
                                        src="{{ $product->getFirstMediaUrl('main_image') ?? 'assets/img/shop_01.jpg' }}" 
                                        alt="{{ $product->title }}">
                                    <div class="card-img-overlay rounded-0 product-overlay d-flex align-items-center justify-content-center">
                                        <ul class="list-unstyled">
                                            <li><a class="btn btn-success text-white" href="#"><i class="far fa-heart"></i></a></li>
                                            <li><a class="btn btn-success text-white mt-2" href="{{ route('web.products.details', ['product' => $product->id]) }}"><i class="far fa-eye"></i></a></li>
                                            <li><a class="btn btn-success text-white mt-2 btn-add-cart" href="#" data-id="{{ $product->id }}"><i class="fas fa-cart-plus"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a href="{{ route('products.show', $product->id) }}" class="h3 text-decoration-none">{{ $product->title }}</a>
                                    <!-- <ul class="w-100 list-unstyled d-flex justify-content-between mb-0">
                                        <li>{{ $product->sizes ?? 'M/L/X/XL' }}</li>
                                        <li class="pt-2">
                                            @foreach($product->colors ?? [] as $color)
                                                <span class="product-color-dot color-dot-{{ $color }} float-left rounded-circle ml-1"></span>
                                            @endforeach
                                        </li>
                                    </ul> -->
                                    <ul class="list-unstyled d-flex justify-content-center mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa fa-star {{ $i <= $product->rating ? 'text-warning' : 'text-muted' }}"></i>
                                        @endfor
                                    </ul>
                                    <p class="text-center mb-0">${{ $product->price }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center w-100">لا توجد منتجات متاحة.</p>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="row">
                    <div class="col-12">
                        {{ $products->withQueryString()->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- End Content -->

    <!-- Start Brands -->
    <section class="bg-light py-5">
        <div class="container my-4">
            <div class="row text-center py-3">
                <div class="col-lg-6 m-auto">
                    <h1 class="h1">Our Brands</h1>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod
                        Lorem ipsum dolor sit amet.
                    </p>
                </div>
                <div class="col-lg-9 m-auto tempaltemo-carousel">
                    <div class="row d-flex flex-row">
                        <!--Controls-->
                        <div class="col-1 align-self-center">
                            <a class="h1" href="#multi-item-example" role="button" data-bs-slide="prev">
                                <i class="text-light fas fa-chevron-left"></i>
                            </a>
                        </div>
                        <!--End Controls-->

                        <!--Carousel Wrapper-->
                        <div class="col">
                            <div class="carousel slide carousel-multi-item pt-2 pt-md-0" id="multi-item-example" data-bs-ride="carousel">
                                <!--Slides-->
                                <div class="carousel-inner product-links-wap" role="listbox">

                                    <!--First slide-->
                                    <div class="carousel-item active">
                                        <div class="row">
                                            @foreach($brands as $index => $brand)
                                            <div class="col-3 p-md-5">
                                                <a href="{{ route('web.products.index', ['brand' => $brand->id]) }}"><img class="img-fluid brand-img" src="{{ $brand->getFirstMediaUrl('brands') }}" alt="{{ $brand->title }}"></a>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!--End First slide-->


                                </div>
                                <!--End Slides-->
                            </div>
                        </div>
                        <!--End Carousel Wrapper-->

                        <!--Controls-->
                        <div class="col-1 align-self-center">
                            <a class="h1" href="#multi-item-example" role="button" data-bs-slide="next">
                                <i class="text-light fas fa-chevron-right"></i>
                            </a>
                        </div>
                        <!--End Controls-->
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--End Brands-->

@endsection