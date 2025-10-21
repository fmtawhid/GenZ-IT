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

    <style>
        
    </style>
@endsection





@php
    $index =1;
@endphp


@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1 class="">{{ __('Order List') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Order List') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card card-body" style="overflow-x: scroll;">
                    <table class="table table-border">
                        <tr>
                            <th>SN</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>

                        @foreach ($order as $item)
                            <tr>
                                <td>{{$index++}}</td>
                                <td>{{$item->product_title}}</td>
                                <td>{{$item->total_amount}}</td>
                                <td>{{$item->cus_name}}</td>
                                <td>{{$item->cus_email}}</td>
                                <td> <span class="text-white px-2 rounded 
                                    @if ($item->status == 'Pending') bg-warning 
                                    @elseif($item->status == 'Reject') bg-danger 
                                    @elseif($item->status == 'Processing') bg-primary 
                                    @elseif($item->status == 'Delivered') bg-success 
                                    @endif">
                                    {{ $item->status }}
                                </span></td>
                                <th class="text-center">
                                    <a onclick="deleteData({{ $item->id }})" href="javascript:;"  class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    <a href="/admin/store-order-list/edit/{{$item->id}}" class="btn btn-primary btn-sm"><i  class="fas fa-eye"></i></a>
                                </th>
                            </tr>
                        @endforeach
                    </table>
                </div>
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



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                // Send delete request to the server
                $.ajax({
                    url: '/admin/categories/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire(
                            'Deleted!',
                            'Category has been deleted.',
                            'success'
                        );
                        // Optionally, remove the table row
                        location.reload(); // Refresh the page to reflect the change
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error!',
                            'There was an error deleting the category.',
                            'error'
                        );
                    }
                });
            }
        });
    }
</script>
@endsection


@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('backend/js/default/courses.js') }}"></script>
    <script src="{{ asset('backend/js/sweetalert.js') }}"></script>
@endpush
