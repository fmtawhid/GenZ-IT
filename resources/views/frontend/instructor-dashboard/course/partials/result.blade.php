@extends('frontend.instructor-dashboard.layouts.master')

@php
    $index = 1;
@endphp

@section('dashboard-contents')
<div>
    <h3 class="text-center mb-4">Exam Result</h3>
    <div class="d-md-flex gap-3 my-4">
        <div class="card col-lg-4  col-sm-12">
            <img width="100px" class="mx-auto" src="{{asset('/uploads/website-images/student-grades.png')}}" alt="">
            <p class="card-title text-center my-3">Total Student: {{count($quizResult)}}</p>
        </div>
        <div class="card col-lg-4  col-sm-12">
            <img width="100px" class="mx-auto" src="{{asset('/uploads/website-images/student-grades.png')}}" alt="">
            <p class="card-title text-center my-3">Total Passed: {{$passed}}</p>
        </div>
        <div class="card col-lg-4  col-sm-12">
            <img width="100px" class="mx-auto" src="{{asset('/uploads/website-images/student-grades.png')}}" alt="">
            <p class="card-title text-center my-3">Total Failed: {{count($quizResult) - $passed}}</p>
        </div>
    </div>

    <table class="table table-border">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mark</th>
            <th>Status</th>
        </tr>

        @foreach ($quizResult as $item)
            <tr>
                <td>{{$index++}}</td>
                <td>{{$item->user->name}}</td>
                <td>{{$item->user->email}}</td>
                <td>{{$item->user_grade}}</td>
                <td>{{$item->status}}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection