<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $service_categories = ServiceCategory::latest()->get();
        return view('admin.service_categories.index', compact('service_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Service Category';
        return view('admin.service_categories.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255"
        ]);

        $serviceCategory = new ServiceCategory();

        $serviceCategory->title = $request->title;
        $serviceCategory->title_ar = $request->title_ar; 
        $serviceCategory->save();
        
        
        $notify[] = ['success', __('Service category added successfully!')];

        return to_route('admin.service_categories.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service_categories = ServiceCategory::find($id);

        $title = "Edit Service Category";

        return view('admin.service_categories.edit', compact('service_categories', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255"
        ]);

        $serviceCategory = ServiceCategory::find($id);

        $serviceCategory->title = $request->title;
        $serviceCategory->title_ar = $request->title_ar; 
        $serviceCategory->save();
        
        $notify[] = ['success', __('Service category updated successfully!')];

        return to_route('admin.service_categories.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destory(string $id)
    {
        $serviceCategory = ServiceCategory::find($id);

        $serviceCategory->delete();

        $notify[] = ['success', __('Service category delete successfully!')];

        return to_route('admin.service_categories.index')->withNotify($notify);
    }
}
