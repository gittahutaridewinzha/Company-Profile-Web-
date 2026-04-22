<?php

namespace App\Http\Controllers;

use App\Models\Timeline;
use Illuminate\Http\Request;

class TimelineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $timeline = Timeline::all();
        return view('back-end.pages.timeline.index', compact('timeline'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('back-end.pages.timeline.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'timeline'=>'required|string',
        ]);


        Timeline::create([
            'timeline'=>$request->timeline,
        ]);

        return redirect()->route('timeline.index')->with('success', 'data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $timeline = Timeline::FindorFail($id);
        return view('back-end.pages.timeline.edit', compact('timeline'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'timeline'=>'required|string',
        ]);

        $timeline = Timeline::FindOrFail($id);

        $timeline->timeline = $request->timeline;

        return redirect()->route('timeline.index')->with('success', 'data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $timeline =  Timeline::FindorFail($id);

        $timeline->delete();

        return redirect()->route('timeline.index')->with('success', 'data berhasil di hapus');
    }
}
