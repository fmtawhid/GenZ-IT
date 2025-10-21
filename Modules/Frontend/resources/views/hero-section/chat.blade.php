@extends('admin.master_layout')
@section('title')
    <title>{{ __('Chat Section') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Chat Section') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Dashboard') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Update Chat Section') }}</h4>
                            </div>
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                <form method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label for="title">Title <span class="text-danger">*</span></label>
                                        <input type="text" value="{{ $livechat->title }}" placeholder="Enter chat title"
                                            name="title" class="form-control">
                                        @error('title')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="whatsapp">Whatsapp Nnmber<span class="text-danger">*</span></label>
                                        <input type="text" value="{{ $livechat->whatsapp }}" placeholder="+8801000000000"
                                            name="whatsapp" class="form-control">
                                        @error('whatsapp')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Enter Mobile Nnmber<span class="text-danger">*</span></label>
                                        <input type="text" value="{{ $livechat->phone }}" placeholder="+8801000000000"
                                            name="phone" class="form-control">
                                        @error('phone')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="live_chat">Live Chat Link<span class="text-danger">*</span></label>
                                        <input type="text" value="{{ $livechat->live_chat }}"
                                            placeholder="https://example.com/chat/45435" name="live_chat"
                                            class="form-control">
                                        @error('live_chat')
                                            <p class="text-danger">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="text-center col mt-4">
                                        <x-admin.save-button :text="__('Save')">
                                        </x-admin.save-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
