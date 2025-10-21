@extends('frontend.student-dashboard.layouts.master')


@php
    $index = 1;
@endphp



<style>
    .btn-dashboard {
        padding: .10rem .4rem;
        font-size: 12px;
        box-shadow: 0 2px 6px #acb5f6;
        color: #fff !important;
        background-color: #6777ef;
        border-color: #6777ef;
        font-weight: 600;
        font-size: 12px;
        line-height: 24px;
        padding: .3rem .8rem;
        letter-spacing: .5px;
        background-color: #2046da !important;
    }
</style>

@section('dashboard-contents')
    <div class="dashboard__content-wrap">
        <div class="dashboard__content-title">
            <h4 class="title">{{ __('My Order') }}</h4>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="dashboard__review-table table-responsive">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>{{ __('No') }}</th>
                                <th>{{ __('Invoice') }}</th>
                                <th>{{ __('Transaction ID') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Total Amount') }}</th>
                                <th>{{ __('Payment') }}</th>
                                <th>{{ __('PDF') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $item)
                                <tr>
                                    <td>{{ $index++ }}</td>
                                    <td>{{ $item->product_title }}</td>
                                    <td>{{ $item->tran_id }}</td>
                                    <td>
                                        <span
                                       class=" text-white
                                       @if ($item->status == 'Pending') bg-warning 
                                       @elseif($item->status == 'Reject') bg-danger 
                                       @elseif($item->status == 'Processing') bg-primary
                                       @elseif($item->status == 'Success') bg-success 
                                       @elseif($item->status == 'Delivered') bg-success @endif  px-2 rounded ">{{ $item->status }}</span>
                                    </td>
                                    <td>{{ $item->total_amount }} ৳</td>
                                    <td>{!! $item->tran_id ? '<span class="bg-primary px-2 rounded text-white">Paid</span>' : 'Unpaid' !!}</td>
                                    <td>{!! $item->product->pdf ? '<div><a href="#" class="btn-dashboard">View</a></div>' : '<span>N/A</span>' !!}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- {{ $orders->links() }} --}}
            </div>
        </div>
    </div>
@endsection
