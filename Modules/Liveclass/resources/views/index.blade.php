@extends('admin.master_layout')
@section('title')
    <title>{{ __('Live class') }}</title>
@endsection

@php
    $index = 1;
@endphp

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Live Class') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Live Class') }}</div>
                </div>
            </div>
        </section>

        <div class="card card-body">
            <div class="card card-body" style="overflow-x: scroll;">
                <table class="table table-border">
                    <tr>
                        <th>SN</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Start At</th>
                        <th class="text-center">Action</th>
                    </tr>

                    @foreach ($liveclasses as $item)
                        <tr>
                            <td>{{ $index++ }}</td>
                            <td>
                                 {{ $item->course->title ?? 'No Course Title' }}
    							<div class="text-black">{{ $item->title }}</div>
                            </td>
                            <td>{{ $item->status }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->start_date . ' ' . $item->start_time)->format('F j, Y g:i A') }}
                            </td>
                            <td>
                                @if ($item->status == 'Upcomming')
                                    <form action="/admin/create-meeting/{{$item->id}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="name" value="{{$item->title}}">
                                        <button type="submit" class="btn btn-primary btn-sm">Start Class</button>
                                    </form>
                                @elseif($item->status == 'Running')
                                    <form action="/admin/end-meeting/{{$item->id}}" method="POST">
                                        <button class="btn btn-danger btn-sm">End Class</button>
                                        @csrf
                                    </form>
                                @else
                                <p>Class End</p>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endsection
