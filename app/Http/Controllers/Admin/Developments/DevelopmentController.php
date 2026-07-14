<?php

namespace App\Http\Controllers\Admin\Developments;

use App\Constants\Status;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Development\Development;
use App\Models\Development\DevelopmentList;
use App\Models\Development\DevelopmentCategory;

class DevelopmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $developments = Development::searchable(['title', 'title_ar'])->paginate(getPaginate());
        return view('admin.developments.developments.index', compact('developments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Development';
        $categories = DevelopmentCategory::where('status', 1)->get();
        return view('admin.developments.developments.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'development_category_id' => 'required',
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'  => 'nullable|image',
            'items' => 'required|array',
            'items.*.title' => 'required|string|max:255',
            'items.*.title_ar' => 'required|string|max:255',
        ]);

        $development = new Development();

        $development->development_category_id = $request->development_category_id;
        $development->title = $request->title;
        $development->title_ar = $request->title_ar;
        $development->status = $request->status ?? 1;
        $development->save();


        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('development'), null, null, null);
            $development->image = $filename;
            $development->save();
        }


        if ($request->items && count($request->items) > 0) {
            foreach ($request->items as $item) {
                DevelopmentList::create([
                    'development_id' => $development->id,
                    'title' => $item['title'],
                    'title_ar' => $item['title_ar'],
                ]);
            }
        }

        $notify[] = ['success', 'Development Service Created Successfully'];

        return redirect()->route('admin.developments.index')->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $title = 'Show Development';
        $development = Development::findOrFail($id);
        $categories = DevelopmentCategory::where('status', 1)->get();
        return view('admin.developments.developments.create', compact('development', 'title', 'categories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = 'Edit Development';
        $development = Development::with('items')->where('id', $id)->first();

        //return $development;
        $categories = DevelopmentCategory::where('status', 1)->get();
        return view('admin.developments.developments.create', compact('development', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'development_category_id' => 'required',
            'title' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'  => 'nullable|image',
            'items' => 'required|array',
            'items.*.title' => 'required|string|max:255',
            'items.*.title_ar' => 'required|string|max:255',
        ]);


        $development = Development::find($id);
        $development->development_category_id = $request->development_category_id;
        $development->title = $request->title;
        $development->title_ar = $request->title_ar;
        $development->status = $request->status ?? $development->status;
        $development->save();


        // Delete existing items

        DevelopmentList::where('development_id', $development->id)->delete();

        if ($request->hasFile('image')) {
            $old = $development->image;
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('development'), null, $old, null);
            $development->image = $filename;
            $development->save();
        }


        if ($request->items && count($request->items) > 0) {
            foreach ($request->items as $item) {
                DevelopmentList::create([
                    'development_id' => $development->id,
                    'title' => $item['title'],
                    'title_ar' => $item['title_ar'],
                ]);
            }
        }

        $notify[] = ['success', 'Development Service Updated Successfully'];

        return redirect()->route('admin.developments.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $development = Development::findOrFail($id);


        if ($development->image) {
            $image = $development->image;
            deleteFile(getFilePath('development') . '/' . $image);
        }


        if($development->items()->count() > 0){
            DevelopmentList::where('development_id', $development->id)->delete();
        }

        $development->delete();


        $notify[] = ['success', 'Development Service Deleted Successfully'];
        return back()->withNotify($notify);
    }

    public function status(Request $request)
    {
        $development = Development::findOrFail($request->id);

        if ($development->status == Status::ACTIVE) {
            $development->status = Status::INACTIVE;
            $notify[] = ['success', 'Development Service Deactivated Successfully'];
        } else {
            $development->status = Status::ACTIVE;
            $notify[] = ['success', 'Development Service Activated Successfully'];
        }
        $development->save();
        return back()->withNotify($notify);
    }
}
