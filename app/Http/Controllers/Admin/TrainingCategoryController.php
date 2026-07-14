<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingCategory;
use Illuminate\Http\Request;

class TrainingCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $training_categories = TrainingCategory::latest()->get();
        return view('admin.training_categories.index', compact('training_categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Traing Category';
        return view('admin.training_categories.create', compact('title'));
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

        $training_categories = new TrainingCategory();

        $training_categories->title = $request->title;
        $training_categories->title_ar = $request->title_ar;
        $training_categories->status = $request->status;
        $training_categories->save();


        $notify[] = ['success', __('Doctor category added successfully!')];

        return to_route('admin.training_category.index')->withNotify($notify);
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
        $training_category = TrainingCategory::find($id);

        $title = "Edit Training Category";

        return view('admin.training_categories.edit', compact('training_category', 'title'));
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

        $training_categories = TrainingCategory::find($id);

        $training_categories->title = $request->title;
        $training_categories->title_ar = $request->title_ar;
        $training_categories->status = $request->status;
        $training_categories->save();

        $notify[] = ['success', __('Training category updated successfully!')];

        return to_route('admin.training_category.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destory(string $id)
    {
        $training_categories = TrainingCategory::find($id);

        $training_categories->delete();

        $notify[] = ['success', __('Training category delete successfully!')];

        return to_route('admin.training_category.index')->withNotify($notify);
    }

    public function status(Request $request)
    {
        $training_categories = TrainingCategory::find($request->id);

        if ($training_categories->status == 1) {
            $training_categories->status = 0;
        } else {
            $training_categories->status = 1;
        }

        $training_categories->save();

        $notify[] = ['success', __('training content  status change successfully!')];

        return to_route('admin.training_category.index')->withNotify($notify);
    }
}
