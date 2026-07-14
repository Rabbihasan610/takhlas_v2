<?php

namespace App\Http\Controllers\Admin\Developments;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Development\DevelopmentCategory;

class DevelopmentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = DevelopmentCategory::searchable(['title', 'title_ar'])->paginate(getPaginate());
        return view('admin.developments.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Development Category';
        return view('admin.developments.categories.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
        ]);

        DevelopmentCategory::create($request->all());
        $notify[] = ['success', 'Category created successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $title = 'Development Category Details';
        $category = DevelopmentCategory::findOrFail($id);
        return view('admin.developments.categories.create', compact('category', 'title'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $category = DevelopmentCategory::findOrFail($id);
        $title = 'Edit Development Category';
        return view('admin.developments.categories.create', compact('category', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DevelopmentCategory $DevelopmentCategory, $id)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
        ]);

        DevelopmentCategory::findOrFail($id)->update($request->all());
        $notify[] = ['success', 'Category updated successfully'];
        return back()->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        DevelopmentCategory::findOrFail($id)->delete();
        $notify[] = ['success', 'Category deleted successfully'];
        return back()->withNotify($notify);
    }
}
