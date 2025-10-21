@extends('admin.master_layout')
@section('title')
    <title>{{ __('Our instructor List') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Edit Instructor') }}</h1>
            </div>
        </section>


        <div class="card card-body">
            <form method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="name">Name <span class="text-danger">*</span></label>
                    <input value="{{$instructor->name}}" type="text" name="name" placeholder="Enter instructor name" class="form-control">
                </div>

                @error('name')
                <span class="text-danger">{{ $message }}</span>
                 @enderror

                <div class="form-group">
                    <label for="email">Email <span class="text-danger">*</span></label>
                    <input type="text" value="{{$instructor->email}}" name="email" placeholder="Enter instructor email" class="form-control">
                </div>


                @error('email')
                <span class="text-danger">{{ $message }}</span>
                 @enderror

                <div class="form-group">
                    <label for="email">Bio <span class="text-danger">*</span></label>
                    <input value="{{$instructor->bio}}" type="text" name="bio" placeholder="Enter bio (10 year exp DU..)" class="form-control">
                </div>

                @error('bio')
                <span class="text-danger">{{ $message }}</span>
                 @enderror

                <div class="form-group">
                    <label for="status">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-control">
                        <option @selected($instructor->satus == '1') value="1">Active</option>
                        <option @selected($instructor->satus == '2') value="2">Inactive</option>
                    </select>
                </div>

                @error('status')
                <span class="text-danger">{{ $message }}</span>
                 @enderror

                <div class="form-group">
                    <label for="email">Description <span class="text-danger">*</span></label>
                    <textarea name="description" rows="10" class="form-control" placeholder="Description">{{$instructor->description}}</textarea>
                </div>
                @error('description')
                <span class="text-danger">{{ $message }}</span>
                 @enderror

                <div class="col-md-12">
                    <div class="form-group">
                        <label>{{ __('Image') }}<span class="text-danger">*</span> Must be size 236*236</label>
                        <div id="image-preview" class="image-preview brand-bg">
                            <label for="image-upload" id="image-label">{{ __('Image') }}</label>
                            <input type="file" name="photo" id="image-upload" accept="image/*">
                            <img id="image-preview-img" src="{{asset($instructor->photo)}}" alt="Image Preview" style="max-width:100%; margin-top:10px;">
                        </div>
                        @error('image')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                
                
                <div class="text-center">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('image-upload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const imgElement = document.getElementById('image-preview-img');
                    imgElement.src = e.target.result;
                    imgElement.style.display = 'block';
                }

                reader.readAsDataURL(file); 
            }
        });
    </script>
@endsection
