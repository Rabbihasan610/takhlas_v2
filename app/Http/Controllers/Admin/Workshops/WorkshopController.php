<?php

namespace App\Http\Controllers\Admin\Workshops;

use App\Constants\Status;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Workshops\Workshop;
use App\Models\Workshops\WorkshopList;

class WorkshopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workshops = Workshop::searchable(['title', 'title_ar'])->paginate(getPaginate());
        return view('admin.workshops.workshop.index', compact('workshops'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Workshop';
        return view('admin.workshops.workshop.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'  => 'nullable|image',
            'items' => 'required|array',
            'items.*.title' => 'required|string|max:255',
            'items.*.title_ar' => 'required|string|max:255',
        ]);

        $workshop = new Workshop();

        $workshop->title = $request->title;
        $workshop->title_ar = $request->title_ar;
        $workshop->status = $request->status ?? 1;
        $workshop->save();


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('workshop'), null, null, null);
            $workshop->image = $filename;
            $workshop->save();
        }


        if ($request->items && count($request->items) > 0) {
            foreach ($request->items as $item) {
                WorkshopList::create([
                    'workshop_id' => $workshop->id,
                    'title' => $item['title'],
                    'title_ar' => $item['title_ar'],
                ]);
            }
        }

        $notify[] = ['success', 'Workshop Service Created Successfully'];

        return redirect()->route('admin.workshops.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $title = 'Show Workshop';
        $workshop = Workshop::findOrFail($id);
        return view('admin.workshops.workshop.create', compact('workshop', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = 'Edit Workshop';
        $workshop = Workshop::with('items')->where('id', $id)->first();

        return view('admin.workshops.workshop.create', compact('workshop', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'  => 'nullable|image',
            'items' => 'required|array',
            'items.*.title' => 'required|string|max:255',
            'items.*.title_ar' => 'required|string|max:255',
        ]);


        $workshop = Workshop::find($id);
        $workshop->title = $request->title;
        $workshop->title_ar = $request->title_ar;
        $workshop->status = $request->status ?? $workshop->status;
        $workshop->save();


        // Delete existing items

        WorkshopList::where('workshop_id', $workshop->id)->delete();

        if ($request->hasFile('image')) {
            $old = $workshop->image;
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('workshop'), null, $old, null);
            $workshop->image = $filename;
            $workshop->save();
        }


        if ($request->items && count($request->items) > 0) {
            foreach ($request->items as $item) {
                WorkshopList::create([
                    'workshop_id' => $workshop->id,
                    'title' => $item['title'],
                    'title_ar' => $item['title_ar'],
                ]);
            }
        }

        $notify[] = ['success', 'Workshop Service Updated Successfully'];

        return redirect()->route('admin.workshops.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $workshop = Workshop::findOrFail($id);


        if ($workshop->image) {
            $image = $workshop->image;
            deleteFile(getFilePath('workshop') . '/' . $image);
        }


        if($workshop->items()->count() > 0){
            WorkshopList::where('workshop_id', $workshop->id)->delete();
        }

        $workshop->delete();


        $notify[] = ['success', 'Workshop Service Deleted Successfully'];
        return back()->withNotify($notify);
    }

    public function status(Request $request)
    {
        $workshop = Workshop::findOrFail($request->id);

        if ($workshop->status == Status::ACTIVE) {
            $workshop->status = Status::INACTIVE;
            $notify[] = ['success', 'Workshop Service Deactivated Successfully'];
        } else {
            $workshop->status = Status::ACTIVE;
            $notify[] = ['success', 'Workshop Service Activated Successfully'];
        }
        $workshop->save();
        return back()->withNotify($notify);
    }
}
