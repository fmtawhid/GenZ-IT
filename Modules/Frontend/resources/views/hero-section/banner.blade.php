@extends('admin.master_layout')
@section('title')
    <title>{{ __('Banner Section') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Banner Section') }}</h1>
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
                                <h4>{{ __('Update Banner Section') }}</h4>
                                
                            </div>
                            <div class="card-body">
                                <form  method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="title">{{ __('Status') }}<span class="text-danger">*</span></label>
                                                <select name="status" class="form-control">
                                                    <option @selected($bannerinfo->status == 1) value="1">Active</option>
                                                    <option @selected($bannerinfo->status == 2) value="2">Inactive</option>
                                                </select>
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="title">{{ __('Target') }}<span class="text-danger">*</span></label>
                                                <select name="target" class="form-control">
                                                    <option @selected($bannerinfo->target == 1) value="1">This page</option>
                                                    <option @selected($bannerinfo->target == 2) value="2">New Page</option>
                                                </select>
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="action_button_text">{{ __('Banner link') }}<span  class="text-danger">*</span></label>
                                                <input type="text" id="action_button_text" name="banner_link"
                                                    value="{{ $bannerinfo->banner_link }}"
                                                    placeholder="{{ __('Action Button Text') }}" class="form-control">
                                                @error('action_button_text')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>{{ __('Banner Background') }}<span class="text-danger"> Size: 1800*180px Ratio: 10:1 </span></label>
                                                <div id="image-preview-2" class="image-preview">
                                                    <label for="image-upload" id="image-label-2">{{ __('Image') }}</label>
                                                    <input type="file" name="banner_background" id="image-upload-2">
                                                </div>
                                                @error('banner_background')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <img class="w-100" src="{{asset($bannerinfo->banner_background)}}" alt="">
                                        </div>



                                        <div class="text-center col mt-4">
                                            <x-admin.save-button :text="__('Save')">
                                            </x-admin.save-button>
                                        </div>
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

@push('js')
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
       
        $.uploadPreview({
            input_field: "#image-upload-2",
            preview_box: "#image-preview-2",
            label_field: "#image-label-2",
            label_default: "{{ __('Choose Icon') }}",
            label_selected: "{{ __('Change Icon') }}",
            no_label: false,
            success_callback: null
        });
    </script>
@endpush
