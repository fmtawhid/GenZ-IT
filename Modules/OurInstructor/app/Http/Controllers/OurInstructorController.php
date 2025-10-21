<?php

namespace Modules\OurInstructor\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\OurInstructor\app\Models\Instructor;

class OurInstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instructor = Instructor::all();
        return view('ourinstructor::index', compact('instructor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ourinstructor::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:instructors,email',
            'bio' => 'required|string|max:500',
            'status' => 'required|in:1,2',
            'description' => 'required|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);



        $imagePath = null;

        $file = $request->file('photo');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/instructors'), $fileName);
        $imagePath = 'uploads/instructors/' . $fileName;



        $instructor = new Instructor();
        $instructor->name = $request->name;
        $instructor->email = $request->email;
        $instructor->bio = $request->bio;
        $instructor->status = $request->status;
        $instructor->description = $request->description;
        $instructor->photo = $imagePath;

        $instructor->save();


        return redirect('/admin/instructor-list')->with('success', 'Instructor added successfully!');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('ourinstructor::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $instructor = Instructor::find($id);
        return view('ourinstructor::edit', compact('instructor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $instructor = Instructor::find($id);

        $imagePath = null;

        $file = $request->file('photo');

        if ($file) {
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/instructors'), $fileName);
            $imagePath = 'uploads/instructors/' . $fileName;
            $instructor->name = $request->name;
            $instructor->email = $request->email;
            $instructor->bio = $request->bio;
            $instructor->status = $request->status;
            $instructor->description = $request->description;
            $instructor->photo = $imagePath;
            $instructor->save();
        } else {
            $instructor->name = $request->name;
            $instructor->email = $request->email;
            $instructor->bio = $request->bio;
            $instructor->status = $request->status;
            $instructor->description = $request->description;
            $instructor->save();
        }

        return redirect('/admin/instructor-list')->with('success', 'Instructor Update successfully!');
    }
    //


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $instructor = Instructor::find($id);

        if (!$instructor) {
            return response()->json(['message' => 'Instructor not found.'], 404);
        }

        // Attempt to delete the instructor
        try {
            $instructor->delete();
            return response()->json(['message' => 'Instructor deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error deleting instructor: ' . $e->getMessage()], 500);
        }
    }

}
