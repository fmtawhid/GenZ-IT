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
                <h1 class="">{{ __('Add Book') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Add Book') }}</div>
                </div>
            </div>
            <div class="section-body">
                <form method="POST" class="card card-body" enctype="multipart/form-data">
                    @csrf
                    <div class="d-md-flex justify-content-between" style="gap: 2rem;">
                        <div class="form-group w-100">
                            <label for="title">Title <span class="text-danger">* Max characters 255</span></label>
                            <input type="text" placeholder="Enter Title" name="title" class="form-control">
                        </div>
                        <div class="form-group w-100">
                            <label for="author">Writer / Author / Publisher <span class="text-danger">*</span></label>
                            <input type="text" placeholder="Enter Writer / Author / Publisher" name="author"
                                class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="price">Price <span class="text-danger">*</span></label>
                        <input type="number" placeholder="Enter Price" name="price" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="category">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-control select2">
                            <option value="null">Select Category</option>
                            @foreach ($categories as $item)
                                <option value="{{ $item->id }}">{{ $item->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-md-flex justify-content-between" style="gap: 2rem;">
                        <div class="form-group w-100">
                            <label for="description">Description</label>
                            <textarea name="description" class="form-control" rows="10" placeholder="Description"></textarea>
                        </div>
                        <div class="form-group w-100">
                            <label for="read_content">Read Content</label>
                            <textarea name="read_content" class="form-control" rows="10" placeholder="Reading Content for customer..."></textarea>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="form-group">
                            <label for="image">Image <span class="text-danger">* 1.5:1 aspect ratio</span></label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category">Book Type <span class="text-danger">*</span></label>
                        <select name="ispdf" class="form-control select2">
                            <option value="null">Select Book Type</option>
                            <option value="1">Hard Copy</option>
                            <option value="1">Soft Copy</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <div class="form-group">
                            <label for="image">PDF</label>
                            <input type="file" name="pdf" class="form-control">
                        </div>
                    </div>

            </div>

            <div class="text-center">
                <button class="btn btn-primary">Save</button>
            </div>

            </form>

    </div>
    </section>
    </div>


    @if (session('success'))
        <script>
            $(document).ready(function() {
                toastr.success("{{ session('success') }}");
            });
        </script>
    @endif
@endsection


@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('backend/js/default/courses.js') }}"></script>
    <script src="{{ asset('backend/js/sweetalert.js') }}"></script>
@endpush
