@extends('admin.master_layout')
@section('title')
    <title>{{ __('Assign Course') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Assign Course') }}</h1>
            </div>
            @if (session('ssuccess'))
                <div class="alert alert-success">
                    {{ session('ssuccess') }}
                </div>
            @endif

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="course">Course <span class="text-danger">*</span></label>
                                        <select name="course" class="form-control">
                                            <option value="null">Select Course</option>
                                            @foreach ($course as $item)
                                            <option value="{{$item->id}}">{{$item->title}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
