<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::searchable(['servicecategory.title'])->latest()->paginate(getPaginate(100));
        return view('admin.services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => "required|string",
            'title_ar' => "required|string",
            'slug' => "required|string",
            'icon'   => 'nullable|image'
        ]);

        $service = new Service();
        $service->title     = $request->title;
        $service->title_ar  = $request->title_ar;
        $service->slug      = $request->slug;
        $service->save();


        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $filename = fileUploader($file, getFilePath('service'), null, null, null);
            $service->icon = $filename;
            $service->save();
        }

        $notify[] = ['success', __('Service created successfully!')];

        return to_route('admin.services.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = Service::find($id);
        $title = "Edit Service";
        return view('admin.services.edit', compact('service', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => "required|string",
            'title_ar' => "required|string",
            'slug' => "required|string",
            'icon'   => 'nullable|image'
        ]);

        $service = Service::find($id);
        $service->title     = $request->title;
        $service->title_ar  = $request->title_ar;
        $service->slug      = $request->slug;
        $service->save();

        if ($request->hasFile('icon')) {
            $old = $service->icon;
            $file = $request->file('icon');
            $filename = fileUploader($file, getFilePath('service'), null, $old, null);
            $service->icon = $filename;
            $service->save();
        }

        $notify[] = ['success', __('Service  updated successfully!')];

        return to_route('admin.services.index')->withNotify($notify);
    }


    public function status($id)
    {
        $service = Service::find($id);

        if ($service->status == 1) {
            $service->status = 0;
            $service->save();
        } else {
            $service->status = 1;
            $service->save();
        }

        $notify[] = ['success', __('Service status  updated successfully!')];

        return to_route('admin.services.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destory(string $id)
    {
        $service = Service::find($id);
        $service->delete();
        $notify[] = ['success', __('Service delete successfully!')];
        return to_route('admin.services.index')->withNotify($notify);
    }
}
