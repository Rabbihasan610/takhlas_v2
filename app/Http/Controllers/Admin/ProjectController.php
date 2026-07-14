<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\PersonalSkill;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $projects = Project::searchable(['title', 'title_ar'])->latest()->paginate(getPaginate());

        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projectStatus = Project::getStatus();
        return view('admin.projects.create', compact('projectStatus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => "required|string|max:191",
            "title_ar" => "required|string|max:191",
            "description" => "required|string",
            "description_ar" => "required|string",
            "image" => "required|image|mimes:jpg,png,jpeg,gif,svg|max:2048",
            "link" => "required|string",
        ]);


        $input = $request->all();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('projects'), null, null, null);
            $input['image'] = $filename;
        }

        Project::create([
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'slug' => slug($request->title),
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'image' => $input['image'],
            'link' => $request->link,
            'user_id' => Auth::guard('admin')->user()->id,
            'status' => $request->status
        ]);


        $notify[] = ['success', 'Project created successfully'];

        return to_route('admin.projects.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        $projectStatus = Project::getStatus();
        return view('admin.projects.edit', compact('project', 'projectStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "title" => "required|string|max:191",
            "title_ar" => "required|string|max:191",
            "description" => "required|string",
            "description_ar" => "required|string",
            "image" => "image|mimes:jpg,png,jpeg,gif,svg|max:2048",
            "link" => "required|string",
            "status" => "required",
            "order_id" => "nullable|integer",
        ]);

        $project = Project::findOrFail($id);

        $input = $request->all();

        $project->update([
            'title' => $request->title,
            'title_ar' => $request->title_ar,
            'slug' => slug($request->title),
            'description' => $request->description,
            'description_ar' => $request->description_ar,
            'link' => $request->link,
            'user_id' => Auth::guard('admin')->user()->id,
            'status' => $request->status,
            'order_id' => $request->order_id ?? $project->order_id,
            'is_project' => $request->has('is_project') ? 1 : 0,
        ]);



        if ($request->hasFile('image')) {
            $old = $project->image;
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('projects'), null, $old, null);
            $project->image = $filename;
            $project->save();
        }

        $notify[] = ['success', 'Project updated successfully'];

        return to_route('admin.projects.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        $notify[] = ['success', 'Project deleted successfully'];
        return to_route('admin.projects.index')->withNotify($notify);
    }
}
