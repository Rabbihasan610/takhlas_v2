<?php

namespace App\Http\Controllers\Admin;

use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Models\DoctorCategory;
use App\Http\Controllers\Controller;

class DoctorCategoryController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctor_categories = DoctorCategory::latest()->get();
        return view('admin.doctor_categories.index', compact('doctor_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Doctor Category';
        return view('admin.doctor_categories.create', compact('title'));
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

        $doctor_category = new DoctorCategory();

        $doctor_category->title = $request->title;
        $doctor_category->title_ar = $request->title_ar; 
        $doctor_category->status = $request->status; 
        $doctor_category->save();
        
        
        $notify[] = ['success', __('Doctor category added successfully!')];

        return to_route('admin.doctor_category.index')->withNotify($notify);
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
        $doctor_category = DoctorCategory::find($id);

        $title = "Edit Doctor Category";

        return view('admin.doctor_categories.edit', compact('doctor_category', 'title'));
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

        $doctor_categories = DoctorCategory::find($id);

        $doctor_categories->title = $request->title;
        $doctor_categories->title_ar = $request->title_ar; 
        $doctor_categories->status = $request->status; 
        $doctor_categories->save();
        
        $notify[] = ['success', __('Doctor category updated successfully!')];

        return to_route('admin.doctor_category.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destory(string $id)
    {
        $doctor_categories = DoctorCategory::find($id);

        $doctor_categories->delete();

        $notify[] = ['success', __('Doctor category delete successfully!')];

        return to_route('admin.doctor_category.index')->withNotify($notify);
    }
}
