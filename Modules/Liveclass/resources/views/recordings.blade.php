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
                        <th class="text-center">Action</th>
                    </tr>

                    @foreach ($record as $item)
                        <tr>
                            <td>{{ $index++ }}</td>
                            <td> {{ $item['recordingName'] }}</td>
                            <td class="text-center">
                                <a target="_blank" href="{{ $item['recordingUrl'] }}" class="btn btn-primary btn-sm">Preview</a>
                                <button class="btn btn-success btn-sm"  onclick="copyToClipboard('{{ $item['recordingUrl'] }}')">Copy</button> 
                                <button type="button" class="btn btn-danger btn-sm"  onclick="confirmDelete('{{ $item['recordingId'] }}')">Delete</button>
                                <!-- Delete Button -->
                                <form id="deleteForm-{{ $item['recordingId'] }}"
                                    action="/admin/liveclass/delete/{{ $item['recordingId'] }}" method="POST">
                                    @csrf
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function fallbackCopyToClipboard(text) {
            var textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed"; // Prevent scrolling to bottom of page in MS Edge.
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                var successful = document.execCommand('copy');
                if (successful) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'The URL has been copied to your clipboard.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    throw new Error('Failed to copy text');
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: 'Failed to copy the URL.',
                });
            }
            document.body.removeChild(textArea);
        }

        function copyToClipboard(url) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Copied!',
                        text: 'The URL has been copied to your clipboard.',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }).catch(function(err) {
                    fallbackCopyToClipboard(url);
                });
            } else {
                fallbackCopyToClipboard(url); // Fallback for older browsers
            }
        }


        // delete 

        function confirmDelete(recordingId) {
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
                // Submit the form if confirmed
                document.getElementById('deleteForm-' + recordingId).submit();
            }
        });
    }

    </script>
@endsection
