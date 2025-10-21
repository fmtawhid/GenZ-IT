@extends('admin.master_layout')
@section('title')
    <title>{{ __('Our instructor List') }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />


@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Instructor List') }}</h1>
            </div>
        </section>

        <div style="text-align: end; margin: 2rem 0rem;">
            <a href="/admin/add-new-instructor" class="btn btn-primary"> <i class="fa fa-plus"></i>{{ __('Add New') }}</a>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive table-invoice">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{ __('SN') }}</th>
                                            <th>{{ __('Photo') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Email') }}</th>
                                            <th>{{ __('Bio') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($instructor as $index => $item)
                                            <tr>
                                                <td>{{ ++$index }}</td>
                                                <td><img height="50px" style="border: 2px solid black; border-radius: 50%;"
                                                        src="{{ asset($item->photo) }}" alt=""></td>
                                                <td>{{ html_decode($item->name) }}</td>
                                                <td>{{ html_decode($item->email) }}</td>
                                                <td>{{ $item->bio }}</td>
                                                <td>{{ $item->status == 1 ? "Active": "Inactive"}}</td>
                                                <td>
                                                    <a onclick="deleteData({{ $item->id }})" href="javascript:;"
                                                        class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                                    <a href="/admin/instructor-list/{{$item->id}}" class="btn btn-success btn-sm"><i
                                                            class="fas fa-edit"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <x-empty-table :name="__('')" route="" create="no" :message="__('No data found!')"
                                                colspan="4"></x-empty-table>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    @if (session('success'))
        <script>
            toastr.success("{{ session('success') }}");
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "5000"
            };
        </script>
    @endif


    <script>

        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Perform the deletion using AJAX
                    $.ajax({
                        url: '/admin/instructor/' + id, // Adjust URL to your delete route
                        type: 'DELETE',
                        data: {
                            "_token": "{{ csrf_token() }}", // CSRF token for security
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'The instructor has been deleted.',
                                'success'
                            ).then(() => {
                                location.reload(); // Reload the page to see the changes
                            });
                        },
                        error: function(response) {
                            Swal.fire(
                                'Error!',
                                'There was a problem deleting the instructor.',
                                'error'
                            );
                        }
                    });
                }
            });
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endsection
