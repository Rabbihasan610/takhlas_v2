<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Models\Education;
use Illuminate\Http\Request;
use App\Models\EducationCategory;
use App\Http\Controllers\Controller;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::searchable(['title', 'title_ar'])->latest()->paginate(getPaginate());
        return view('admin.education.index', compact('educations'));
    }

    public function create()
    {
        $title = 'Create Education';
        $categories = EducationCategory::where('status', 1)->get();
        return view('admin.education.create', compact('title', 'categories'));
    }

    public function store(Request $request)
    {

        $fileValidation = 'required';

        if($request->type == 'file'){
            $fileValidation = 'required|mimes:pdf';
        }elseif($request->type == 'website'){
            $fileValidation = 'required';
        }elseif($request->type == 'youtube'){
            $fileValidation = 'required';
        }

        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
            'category_id' => "required|exists:education_categories,id",
            'image' => "required|image|mimes:jpg,png,jpeg,gif,svg|max:2048",
            'link' => [$fileValidation],
            'type' => "required",
            'description' => "nullable",
            'description_ar' => "nullable",
        ]);

        $education = Education::create($request->all());

        if ($request->hasFile('image')) {
            $old = $education->image;
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('education'), null, $old, null);
            $education->image = $filename;
            $education->save();
        }

        $notify[] = ['success', 'Education created successfully'];
        return back()->withNotify($notify);
    }


    public function edit($id)
    {
        $title = 'Edit Education';
        $education = Education::findOrFail($id);
        $categories = EducationCategory::where('status', 1)->get();
        return view('admin.education.create', compact('title', 'education', 'categories'));
    }

    public function update(Request $request, $id)
    {

        $fileValidation = 'nullable';

        if($request->type == 'file'){
            $fileValidation = 'nullable|mimes:pdf';
        }elseif($request->type == 'website'){
            $fileValidation = 'nullable';
        }elseif($request->type == 'youtube'){
            $fileValidation = 'nullable';
        }

        $request->validate([
            'title' => "required|string|max:255",
            'title_ar' => "required|string|max:255",
            'category_id' => "required|exists:education_categories,id",
            'image' => "nullable|image|mimes:jpg,png,jpeg,gif,svg|max:2048",
            'link' => [$fileValidation],
            'type' => "required",
            'description' => "nullable",
            'description_ar' => "nullable",
        ]);

        $education = Education::findOrFail($id);
        $education->update($request->all());

        if ($request->hasFile('image')) {
            $old = $education->image;
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('education'), null, $old, null);
            $education->image = $filename;
            $education->save();
        }

        $notify[] = ['success', 'Education updated successfully'];
        return back()->withNotify($notify);
    }


    public function destroy($id)
    {
        Education::findOrFail($id)->delete();

        $image = Education::findOrFail($id)->image;

        if ($image) {
            deleteFile(getFilePath('education') . '/' . $image);
        }

        $notify[] = ['success', 'Education deleted successfully'];
        return back()->withNotify($notify);
    }

    public function status(Request $request, $id)
    {
        $education = Education::findOrFail($id);

        if ($education->status == Status::ACTIVE) {
            $education->status = Status::INACTIVE;
        } else {
            $education->status = Status::ACTIVE;
        }

        $education->save();
        $notify[] = ['success', 'Education status updated successfully'];
        return back()->withNotify($notify);
    }
}
