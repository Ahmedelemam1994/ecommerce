@extends('frontend.master')

@section('content')
	  
    <!-- Start Content Page -->
    <div class="container-fluid bg-light py-5">
        <div class="col-md-6 m-auto text-center">
            <h1 class="h1">Contact Us</h1>
            <p>
                Proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                Lorem ipsum dolor sit amet.
            </p>
        </div>
    </div>

    <!-- Start Map -->
    <div id="mapid" style="width: 100%; height: 300px;">
        {{ $settings->map_embed }}
    </div>


    <!-- Start Contact -->
    <div class="container py-5">
        <div class="row py-5">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="col-md-9 m-auto" action="{{ route('contact.store') }}" method="POST" role="form">
                @csrf
                <div class="row">
                    <div class="form-group col-md-6 mb-3">
                        <label for="full_name">full name</label>
                        <input type="text" class="form-control mt-1" required id="full_name" name="full_name" placeholder="full name">
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label for="id_number"> id number</label>
                        <input type="number" class="form-control mt-1" required id="id_number" name="id_number" placeholder="id_number">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6 mb-3">
                        <label for="mobile"> mobile</label>
                        <input type="text" class="form-control mt-1" required id="mobile" name="mobile" placeholder="mobile name">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="notes">note</label>
                    <textarea class="form-control mt-1" id="notes" required name="notes" placeholder="notes" rows="8"></textarea>
                </div>
                <div class="row">
                    <div class="col text-end mt-2">
                        <button type="submit" class="btn btn-success btn-lg px-3">Let’s Talk</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- End Contact -->


@endsection