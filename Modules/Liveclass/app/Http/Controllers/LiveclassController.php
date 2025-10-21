<?php

namespace Modules\Liveclass\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Course\app\Models\LiveClass;

class LiveclassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $liveclasses = LiveClass::with('course')->latest()->get();
        return view('liveclass::index', compact('liveclasses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('liveclass::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('liveclass::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('liveclass::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
