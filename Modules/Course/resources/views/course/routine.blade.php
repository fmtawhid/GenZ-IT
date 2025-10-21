@extends('admin.master_layout')
@section('title')
    <title>{{ __('Course Create') }}</title>
@endsection

@php
     $routine = json_encode($course->routine);
@endphp

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1 class="text-primary">{{ __('Course') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Routine') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card">
                    <div class="card-body">
                        <div class="col-12">
                            @include('frontend.instructor-dashboard.course.navigation')
                            <div class="instructor__profile-form-wrap">
                                <form id="routine-form" action="{{ route('admin.courses.update') }}" method="POST" class="instructor__profile-form course-form">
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
                                                    <th class="border text-center">Time</th>
                                                    <th class="border text-center">Day</th>
                                                    <th class="border text-center">Subject</th>
                                                    <th class="border text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="routine-body">
                                                <!-- JS will populate rows here -->
                                            </tbody>
                                            <tr>
                                                <td class="border">
                                                    <input type="text" id="new-time" class="p-1 border w-100" placeholder="Enter time">
                                                </td>
                                                <td class="border">
                                                    <input type="text" id="new-day" class="p-1 border w-100" placeholder="Enter Day">
                                                </td>
                                                <td class="border">
                                                    <input type="text" id="new-value" class="p-1 border w-100" placeholder="Subject">
                                                    <input type="hidden" id="new_index">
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
            </div>
        </section>

        <!-- Include Sortable.js -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.14.0/Sortable.min.js"></script>

        <script>
            let routineArray = JSON.parse(<?php echo $routine; ?>) || [];
            const sortable = new Sortable(document.getElementById('routine-body'), {
                animation: 150,
                onEnd: function () {
                    updateRoutineArray();
                }
            });

            function renderRoutine() {
                const tableBody = document.getElementById('routine-body');
                tableBody.innerHTML = '';
                routineArray.forEach((item, index) => {
                    const row = `<tr>
                        <td class="border text-center">${item.newTime}</td>
                        <td class="border text-center">${item.day}</td>
                        <td class="border text-center">${item.value}</td>
                        <td class="border text-center">
                            <button type="button" class="bg-warning btn btn-sm" onclick="editRoutine(${index})">Edit</button>
                            <button type="button" class="bg-danger btn btn-sm" onclick="deleteRoutine(${index})">Delete</button>
                        </td>
                    </tr>`;
                    tableBody.insertAdjacentHTML('beforeend', row);
                });
            }

            // Function to add new routine data
            function addRoutine() {
                const newDay = document.getElementById('new-day').value;
                const newValue = document.getElementById('new-value').value;
                const newTime = document.getElementById('new-time').value;
                const new_index = document.getElementById('new_index').value;

                console.log(routineArray[new_index])

                if(new_index){
                    routineArray[new_index] = { day: newDay, value: newValue, newTime: newTime };
                    renderRoutine();
                    document.getElementById('new-day').value = '';
                    document.getElementById('new-value').value = '';
                    document.getElementById('new-time').value = '';
                    updateRoutineField(); 
                }else{
                    routineArray.push({ day: newDay, value: newValue, newTime: newTime });
                    renderRoutine();
                    document.getElementById('new-day').value = '';
                    document.getElementById('new-value').value = '';
                    document.getElementById('new-time').value = '';
                    updateRoutineField();
                }
            }

            // Function to edit routine data
            function editRoutine(index) {
                const item = routineArray[index];
                document.getElementById('new-day').value = item.day;
                document.getElementById('new-value').value = item.value;
                document.getElementById('new-time').value = item.newTime;
                document.getElementById('new_index').value = index;
                // deleteRoutine(index); // Remove the old entry to replace with the updated one

                console.log(index);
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

            // Function to update the array after sorting
            function updateRoutineArray() {
                const rows = document.querySelectorAll('#routine-body tr');
                routineArray = Array.from(rows).map(row => {
                    const columns = row.children;
                    return {
                        newTime: columns[0].innerText,
                        day: columns[1].innerText,
                        value: columns[2].innerText
                    };
                });
                updateRoutineField();
            }

            // Initial rendering of the routine table
            renderRoutine();

            // On form submit, make sure the array is updated in the hidden input
            document.getElementById('routine-form').addEventListener('submit', function() {
                updateRoutineField();
            });
        </script>
    </div>
@endsection
