@extends('frontend.instructor-dashboard.layouts.master')

@php
     $routine = json_encode($course->routine);
@endphp

@section('dashboard-contents')
    <div class="dashboard__content-wrap">

        <div class="dashboard__content-title d-flex justify-content-between">
            <h4 class="title">{{ __('Create Course') }}</h4>
        </div>
        <div class="row">
            <div class="col-12">
                @include('frontend.instructor-dashboard.course.navigation')
                <div class="instructor__profile-form-wrap">
                    <form id="routine-form" action="{{ route('instructor.courses.update') }}" method="POST" class="instructor__profile-form course-form">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="step" value="4">
                        <input type="hidden" name="next_step" value="5">
                        <!-- Hidden field to store the routine array -->
                        <input type="hidden" name="routine" id="routine" value="">

                        <div>
                            <table class="table table-border" id="routine-table">
                                <thead>
                                    <tr>
                                        <th class="border text-center">Day / Shift</th>
                                        <th class="border text-center">Time / Subject</th>
                                        <th class="border text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="routine-body">
                                    <!-- JS will populate rows here -->
                                </tbody>

                                <tr>
                                    <td class="border">
                                        <input type="text" id="new-day" class="p-1 border w-100" placeholder="Enter Day / Shift">
                                    </td>
                                    <td class="border">
                                        <input type="text" id="new-value" class="p-1 border w-100" placeholder="Time / Subject">
                                    </td>
                                    <td class="border text-center">
                                        <button style="scale: 0.7;" type="button" class="btn-primary btn" onclick="addRoutine()">Add</button>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div>
                            <button class="btn btn-primary" type="submit">{{ __('Save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Convert PHP routine data into JavaScript array
        let routineArray = JSON.parse(<?php echo $routine; ?>) || [];


        // Function to render the routine array in the table
        function renderRoutine() {
            const tableBody = document.getElementById('routine-body');
            tableBody.innerHTML = '';
            routineArray.forEach((item, index) => {
                const row = `<tr>
                    <td class="border text-center">${item.day}</td>
                    <td class="border text-center">${item.value}</td>
                    <td class="border text-center"><button type="button" style="scale: 0.7;" class="bg-danger btn" onclick="deleteRoutine(${index})">Delete</button></td>
                </tr>`;
                tableBody.insertAdjacentHTML('beforeend', row);
            });
        }

        // Function to add new routine data
        function addRoutine() {
            const newDay = document.getElementById('new-day').value;
            const newValue = document.getElementById('new-value').value;

            if (newDay && newValue) {
                routineArray.push({ day: newDay, value: newValue });
                renderRoutine();
                document.getElementById('new-day').value = '';
                document.getElementById('new-value').value = '';
                updateRoutineField();
            } else {
                alert('Please fill in both fields');
            }
        }

        // Function to delete a routine item
        function deleteRoutine(index) {
            routineArray.splice(index, 1);
            renderRoutine();
            updateRoutineField();
        }

        // Function to update the hidden routine input field with the JSON string
        function updateRoutineField() {
            document.getElementById('routine').value = JSON.stringify(routineArray);
        }

        // Initial rendering of the routine table
        renderRoutine();

        // On form submit, make sure the array is updated in the hidden input
        document.getElementById('routine-form').addEventListener('submit', function() {
            updateRoutineField();
        });
    </script>
@endpush
