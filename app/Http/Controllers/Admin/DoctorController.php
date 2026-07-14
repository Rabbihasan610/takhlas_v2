<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorCategory;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctor = Doctor::with('category')->latest()->get();
        return view('admin.doctors.index', compact('doctor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Doctor';
        $categories = DoctorCategory::where('status', 1)->get();
        return view('admin.doctors.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => "required|string|max:255",
            'name_ar' => "required|string|max:255",
            'designation' => "required|string",
            'designation_ar' => "required|string",
            'education' => "required|string",
            'education_ar' => "required|string",
            'status' => "required"
        ]);

        $doctor = new Doctor();

        $doctor->category_id = $request->category_id;
        $doctor->name = $request->name;
        $doctor->name_ar = $request->name_ar;
        $doctor->designation = $request->designation;
        $doctor->designation_ar = $request->designation_ar;
        $doctor->education = $request->education;
        $doctor->education_ar = $request->education_ar;
        $doctor->status = $request->status;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('doctor'), null, null, null);
            $doctor->image = $filename;
            $doctor->save();
        }

        $doctor->save();


        $notify[] = ['success', __('Doctor added successfully!')];

        return to_route('admin.doctor.index')->withNotify($notify);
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
        $doctor = Doctor::find($id);
        $categories = DoctorCategory::where('status', 1)->get();
        $title = "Edit Doctor ";

        return view('admin.doctors.edit', compact('doctor', 'title', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => "required|string|max:255",
            'name_ar' => "required|string|max:255",
            'designation' => "required|string",
            'designation_ar' => "required|string",
            'education' => "required|string",
            'education_ar' => "required|string",
            'status' => "required"
        ]);

        $doctor = Doctor::find($id);
        $doctor->name = $request->name;
        $doctor->name_ar = $request->name_ar;
        $doctor->designation = $request->designation;
        $doctor->designation_ar = $request->designation_ar;
        $doctor->education = $request->education;
        $doctor->education_ar = $request->education_ar;
        $doctor->status = $request->status;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = fileUploader($file, getFilePath('doctor'), null, null, null);
            $doctor->image = $filename;
            $doctor->save();
        }

        $doctor->save();

        $notify[] = ['success', __('Doctor  updated successfully!')];

        return to_route('admin.doctor.index')->withNotify($notify);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $doctor = Doctor::find($id);

        $doctor->delete();
        

        $notify[] = ['success', __('Doctor  delete successfully!')];

        return to_route('admin.doctor.index')->withNotify($notify);
    }

    public function status(Request $request)
    {
        $doctor = Doctor::find($request->id);
        
        if($doctor->status == 1){
            $doctor->status = 0;
        }else{
            $doctor->status = 1;
        }

        $doctor->save();

        $notify[] = ['success', __('Doctor  status change successfully!')];

        return to_route('admin.doctor.index')->withNotify($notify);
    }
}
