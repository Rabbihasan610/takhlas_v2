<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use Illuminate\Http\Request;
use App\Models\EducationCategory;
use App\Http\Controllers\Controller;

class EducationCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = EducationCategory::searchable(['title', 'title_ar'])->latest()->paginate(getPaginate());
        return view('admin.education_categories.index', compact('categories'));
    }

    public function create()
    {
        $title = 'Create Education Category';
        return view('admin.education_categories.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
            'type' => "required|in:basic,online",
        ]);

        EducationCategory::create($request->all());
        $notify[] = ['success', 'Category created successfully'];
        return back()->withNotify($notify);
    }

    public function edit($id)
    {
        $title = 'Edit Education Category';
        $category = EducationCategory::findOrFail($id);
        return view('admin.education_categories.create', compact('title', 'category'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
            'type' => "required|in:basic,online",
        ]);

        $category = EducationCategory::findOrFail($id);
        $category->update($request->all());
        $notify[] = ['success', 'Category updated successfully'];
        return back()->withNotify($notify);
    }

    public function destroy($id)
    {
        EducationCategory::findOrFail($id)->delete();
        $notify[] = ['success', 'Category deleted successfully'];
        return back()->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        $category = EducationCategory::findOrFail($id);

        if ($category->status == Status::ACTIVE) {
            $category->status = Status::INACTIVE;
        } else {
            $category->status = Status::ACTIVE;
        }

        $category->save();
        $notify[] = ['success', 'Category status updated successfully'];
        return back()->withNotify($notify);
    }
}
