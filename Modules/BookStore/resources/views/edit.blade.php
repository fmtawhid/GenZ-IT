@extends('admin.master_layout')
@section('title')
    <title>{{ __('Book Store category') }}</title>
    <!-- Include toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Include toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
@endsection



@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1 class="">{{ __('Store Category') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Courses List') }}</div>
                </div>
            </div>
            <div class="section-body">
                <form method="POST" class="card card-body">
                    @csrf
                    <div class="form-group">
                        <label for="category_name">Category Name <span class="text-danger">*</span></label>
                        <input type="text" placeholder="Category Name" value="{{$categories->category_name}}" name="category_name" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="category_name">Category slug <span class="text-danger">*</span></label>
                        <input type="text" placeholder="Category slug" name="category_slug" value="{{$categories->category_slug}}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="category_order">Category order</label>
                        <input  type="text" placeholder="Category order" name="category_order" value="{{$categories->category_order}}" class="form-control">
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">save</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection


@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('backend/js/default/courses.js') }}"></script>
    <script src="{{ asset('backend/js/sweetalert.js') }}"></script>
@endpush
