<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\Request;

class EventCategoryController extends Controller
{
        /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event_category = EventCategory::latest()->get();
        return view('admin.event_categories.index', compact('event_category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Event Category';
        return view('admin.event_categories.create', compact('title'));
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

        $event_category = new EventCategory();

        $event_category->title = $request->title;
        $event_category->title_ar = $request->title_ar; 
        $event_category->status = $request->status; 
        $event_category->save();
        
        
        $notify[] = ['success', __('Event Ccategory added successfully!')];

        return to_route('admin.event_category.index')->withNotify($notify);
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
        $event_category = EventCategory::find($id);

        $title = "Edit Event Category";

        return view('admin.event_categories.edit', compact('event_category', 'title'));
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

        $event_category = EventCategory::find($id);

        $event_category->title = $request->title;
        $event_category->title_ar = $request->title_ar; 
        $event_category->status = $request->status; 
        $event_category->save();
        
        $notify[] = ['success', __('Event category updated successfully!')];

        return to_route('admin.event_category.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destory(string $id)
    {
        $event_category = EventCategory::find($id);

        $event_category->delete();

        $notify[] = ['success', __('Event Category Delete successfully!')];

          return to_route('admin.event_category.index')->withNotify($notify);
    }
}
