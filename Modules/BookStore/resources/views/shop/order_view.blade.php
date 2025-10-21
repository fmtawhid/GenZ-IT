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
    $index =1;
@endphp


@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1 class="">{{ __('View order') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Order View') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card card-body" style="overflow-x: scroll;">
                    <table class="table tablr-border">
                        <tr class="border">
                            <td class="border">#</td>
                            <td class="border">Order Details</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Title</td>
                            <td class="border">{{$order->product_title}}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Tran_id </td>
                            <td class="border">{{$order->tran_id }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Paid Amount </td>
                            <td class="border">{{$order->total_amount }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Currency</td>
                            <td class="border">{{$order->currency }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Customer Name</td>
                            <td class="border">{{$order->cus_name}}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Customer Email</td>
                            <td class="border">{{$order->cus_email }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Customer Phone</td>
                            <td class="border">{{$order->cus_phone }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Customer City</td>
                            <td class="border">{{$order->cus_city }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Customer Address</td>
                            <td class="border">{{$order->cus_add1 }}</td>
                        </tr>
                        <tr class="border">
                            <td class="border">Status</td>
                            <td class="border">
                                <select onchange="handleStatus()" name="status" id="status">
                                    <option @selected($order->status == 'Pending') value="Pending">Pending</option>
                                    <option @selected($order->status == 'Processing') value="Processing">Processing</option>
                                    <option @selected($order->status == 'Reject') value="Reject">Reject</option>
                                    <option @selected($order->status == 'Refund') value="Refund">Refund</option>
                                    <option @selected($order->status == 'Delivered') value="Delivered">Delivered</option>
                                </select>
                            </td>
                        </tr>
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


    <script>
        const handleStatus = () => {
            const status = document.getElementById('status').value;
            const url = `/admin/store-order-list/edit/{{$order->id}}`;
    
            fetch(url, {
                method: "PUT",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);
                if (data.message) {
                    toastr.success(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
    



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection


@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('backend/js/default/courses.js') }}"></script>
    <script src="{{ asset('backend/js/sweetalert.js') }}"></script>
@endpush
