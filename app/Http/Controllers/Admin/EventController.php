<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $event = Event::with('category')->latest()->get();
        return view('admin.event.index', compact('event'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Event';
        $categories = EventCategory::where('status', 1)->get();
        return view('admin.event.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => "required|string",
            'title_ar' => "required|string",
            'status' => "required"
        ]);

        $event = new Event();
        $event->title = $request->title;
        $event->title_ar = $request->title_ar;
        $event->category_id = $request->category_id;
        $event->status = $request->status;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('event'), null, null, null);
            $event->image = $filename;
            $event->save();
        }

        $event->save();

        $notify[] = ['success', __('Event added successfully!')];

        return to_route('admin.event.index')->withNotify($notify);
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
        $event = Event::find($id);
        $categories = EventCategory::where('status', 1)->get();
        $title = "Edit Doctor ";

        return view('admin.event.edit', compact('event', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => "required|string",
            'title_ar' => "required|string",
            'status' => "required"
        ]);

        $event = Event::find($id);
        $event->title = $request->title;
        $event->title_ar = $request->title_ar;
        $event->category_id = $request->category_id;
        $event->status = $request->status;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('event'), null, null, null);
            $event->image = $filename;
            $event->save();
        }

        $event->save();

        $notify[] = ['success', __('Event  updated successfully!')];

        return to_route('admin.event.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $event = Event::find($id);

        $event->delete();
        $notify[] = ['success', __('Event  delete successfully!')];

        return to_route('admin.event.index')->withNotify($notify);
    }

    public function status(Request $request)
    {
        $event = Event::find($request->id);

        if ($event->status == 1) {
            $event->status = 0;
        } else {
            $event->status = 1;
        }

        $event->save();

        $notify[] = ['success', __('Event  status change successfully!')];

        return to_route('admin.event.index')->withNotify($notify);
    }
}
