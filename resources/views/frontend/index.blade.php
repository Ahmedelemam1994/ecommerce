@extends('frontend.master')

@section('content')
	
    <!-- Start Banner Hero -->
		<div id="template-mo-zay-hero-carousel" class="carousel slide" data-bs-ride="carousel">
			<ol class="carousel-indicators">
				@foreach($sliders as $index => $slider)
					<li data-bs-target="#template-mo-zay-hero-carousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></li>
				@endforeach
			</ol>

			<div class="carousel-inner">
				@foreach($sliders as $index => $slider)
					<div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
						<div class="container">
							<div class="row p-5">
								<div class="mx-auto col-md-8 col-lg-6 order-lg-last">
									<img class="img-fluid" src="{{ $slider->getFirstMediaUrl('sliders') }}" alt="{{ $slider->title }}">
								</div>
								<div class="col-lg-6 mb-0 d-flex align-items-center">
									<div class="text-align-left align-self-center">
										<h1 class="h1 text-success"><b>{{ $slider->title }}</b></h1>
										<p>
											{{ $slider->content }}
										</p>
									</div>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			</div>

			<a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="prev">
				<i class="fas fa-chevron-left"></i>
			</a>
			<a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-zay-hero-carousel" role="button" data-bs-slide="next">
				<i class="fas fa-chevron-right"></i>
			</a>
		</div>
    <!-- End Banner Hero -->


    <!-- Start Categories of The Month -->
    <section class="container py-5">
        <div class="row text-center pt-3">
            <div class="col-lg-6 m-auto">
                <h1 class="h1">Categories of The Month</h1>
                <p>
                    Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                    deserunt mollit anim id est laborum.
                </p>
            </div>
        </div>
        <div class="row">
			@foreach($categories as $index => $category)
            <div class="col-12 col-md-4 p-5 mt-3">
                <a href="{{ route('web.products.index', ['category' => $category->id]) }}"><img src="{{ $category->getFirstMediaUrl('categories') }}" class="rounded-circle img-fluid border"></a>
                <h5 class="text-center mt-3 mb-3">{{ $category->title }}</h5>
                <p class="text-center"><a class="btn btn-success">Go Shop</a></p>
            </div>
			@endforeach
        </div>
    </section>
    <!-- End Categories of The Month -->


    <!-- Start Featured Product -->
    <section class="bg-light">
        <div class="container py-5">
            <div class="row text-center py-3">
                <div class="col-lg-6 m-auto">
                    <h1 class="h1">last Product</h1>
                    <p>
                        Reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                        Excepteur sint occaecat cupidatat non proident.
                    </p>
                </div>
            </div>
            <div class="row">
				@foreach($footerProducts as $index => $product)
                <div class="col-12 col-md-4 mb-4">
                    <div class="card h-100">
                        <a href="{{ route('web.products.details', ['product' => $product->id]) }}">
                            <img src="{{ $product->getFirstMediaUrl('main_image') }}" class="card-img-top" alt="{{ $product->title }}">
                        </a>
                        <div class="card-body">
                            <ul class="list-unstyled d-flex justify-content-between">
                                <li>
                                    <i class="text-warning fa fa-star"></i>
                                    <i class="text-warning fa fa-star"></i>
                                    <i class="text-warning fa fa-star"></i>
                                    <i class="text-muted fa fa-star"></i>
                                    <i class="text-muted fa fa-star"></i>
                                </li>
                                <li class="text-muted text-right">{{ $product->price }}</li>
                            </ul>
                            <a href="{{ route('web.products.details', ['product' => $product->id]) }}" class="h2 text-decoration-none text-dark">{{ $product->title }}</a>
                            <p class="card-text">
                                {{ $product->content }}
                            </p>
                            <p class="text-muted">Reviews (24)</p>
                        </div>
                    </div>
                </div>
				@endforeach
            </div>
        </div>
    </section>
    <!-- End Featured Product -->

@endsection