<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TimelinesProject;
use Illuminate\Http\Request;

class TimelineProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $timelineproject = TimelinesProject::all();
        return view('back-end.pages.timeline-project.index', compact('timelineproject'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $project = Project::findOrFail($id);
        $timelines = $project->timelinesProjects()->with('timeline')->get();

        return view('back-end.pages.project.timeline-edit', compact('project', 'timelines'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        foreach ($request->statuses as $timelinesProjectId => $status) {
            $timelineProject = TimelinesProject::find($timelinesProjectId);
            if ($timelineProject) {
                $timelineProject->status = $status;
                $timelineProject->save();
            }
        }

        return redirect()->route('projects.index')->with('success', 'Timeline project berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
