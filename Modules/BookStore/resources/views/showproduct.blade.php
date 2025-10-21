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



@php
    $index = 1;
@endphp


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
                <div class="card card-body" style="overflow-x: scroll;">
                    <h4>Categories List</h4>

                    <table class="table table-border">
                        <tr>
                            <th>SN</th>
                            <th>Name</th>
                            <th>Photo</th>
                            <th>Price</th>
                            <th class="text-center">PDF</th>
                        </tr>

                        @foreach ($products as $item)
                            <tr>
                                <td>{{ $index++ }}</td>
                                <td>{{ $item->title }}</td>
                                <td><img height="50px" src="{{ asset($item->image) }}" alt="img"></td>
                                <td>{{ $item->price }} <span>৳</span> </td>
                                <td class="text-center">
                                    {!! $item->pdf
                                        ? '<a class="btn btn-primary" data-toggle="modal" data-target="#pdfModal" onclick="loadPdf(\'' .
                                            asset($item->pdf) .
                                            '\')" href="javascript:;">View</a>'
                                        : 'N/A' !!}
                                </td>
                                <th class="text-center">
                                    <a onclick="deleteData({{ $item->id }})" href="javascript:;"
                                        class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    <a href="/admin/store-product-edit/{{ $item->id }}" class="btn btn-success btn-sm"><i
                                            class="fas fa-edit"></i></a>
                                </th>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </section>
    </div>


    <!-- Modal Structure -->
    <div class="modal fade" id="pdfModal" tabindex="-1" role="dialog" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header px-3">
                    <h5 class="modal-title" id="pdfModalLabel">PDF View</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe id="pdfFrame" src="" style="width:100%; height:500px;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>



    @if (session('success'))
        <script>
            $(document).ready(function() {
                toastr.success("{{ session('success') }}");
            });
        </script>
    @endif



    <script>
        function loadPdf(pdfUrl) {
            document.getElementById('pdfFrame').src = pdfUrl;
        }
    </script>


    <script>
        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Send DELETE request to server
                    $.ajax({
                        url: '/admin/store-category/' + id, // URL to your delete route
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}' // Pass CSRF token
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'The product has been deleted.',
                                'success'
                            )
                            // Reload the page or remove the row dynamically
                            location.reload();
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'There was an issue deleting the product.',
                                'error'
                            )
                        }
                    });
                }
            });
        }
    </script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection


@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('backend/js/default/courses.js') }}"></script>
    <script src="{{ asset('backend/js/sweetalert.js') }}"></script>
@endpush
