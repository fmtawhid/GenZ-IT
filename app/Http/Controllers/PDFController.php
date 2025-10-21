<?php

namespace App\Http\Controllers;
use PDF;
use App\Models\Course;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    public function downloadRoutine(Request $request)
{
    $course = Course::find($request->course_id);  // Assuming you are getting the course ID from request
    $routine = json_decode($course->routine, true);  // Decode the routine

    // Generate PDF
    return view('pdf.routine', compact('routine'));  // Load view for PDF
}
}
