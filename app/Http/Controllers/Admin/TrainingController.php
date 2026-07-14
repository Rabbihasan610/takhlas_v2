<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\training;
use App\Models\TrainingCategory;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
      /**
       * Display a listing of the resource.
       */
      public function index()
      {
            $training = training::with('category')->latest()->get();
            return view('admin.training.index', compact('training'));
      }

      /**
       * Show the form for creating a new resource.
       */
      public function create()
      {
            $title = 'Create Doctor';
            $categories = TrainingCategory::where('status', 1)->get();
            return view('admin.training.create', compact('title', 'categories'));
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

            $training = new training();
            $training->title = $request->title;
            $training->title_ar = $request->title_ar;
            $training->category_id = $request->category_id;
            $training->status = $request->status;
            if ($request->hasFile('image')) {
                  $file = $request->file('image');
                  $filename = fileUploader($file, getFilePath('training'), null, null, null);
                  $training->image = $filename;
                  $training->save();
            }

            $training->save();


            $notify[] = ['success', __('Training Content added successfully!')];

            return to_route('admin.training.index')->withNotify($notify);
      }

      /**
       * Display the specified resource.
       */
      public function show(string $id)
      {
            // Not used in this controller
            // You can remove this method if not needed
      }

      /**
       * Show the form for editing the specified resource.
       */
      public function edit(string $id)
      {
            $training = training::find($id);
            $categories = TrainingCategory::where('status', 1)->get();
            $title = "Edit Training Content";

            return view('admin.training.edit', compact('training', 'title', 'categories'));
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

            $training = training::find($id);
            $training->category_id = $request->category_id;
            $training->title = $request->title;
            $training->title_ar = $request->title_ar;
            $training->status = $request->status;
            if ($request->hasFile('image')) {
                  $file = $request->file('image');
                  $filename = fileUploader($file, getFilePath('training'), null, null, null);
                  $training->image = $filename;
                  $training->save();
            }

            $training->save();


            $notify[] = ['success', __('Training content  updated successfully!')];

            return to_route('admin.training.index')->withNotify($notify);
      }

      /**
       * Remove the specified resource from storage.
       */
      public function destroy(Request $request, $id)
      {
            $training = training::find($id);

            $training->delete();


            $notify[] = ['success', __('Training content  delete successfully!')];

            return to_route('admin.training.index')->withNotify($notify);
      }

      public function status(Request $request)
      {
            $training = training::find($request->id);

            if ($training->status == 1) {
                  $training->status = 0;
            } else {
                  $training->status = 1;
            }

            $training->save();

            $notify[] = ['success', __('training content  status change successfully!')];

            return to_route('admin.training.index')->withNotify($notify);
      }
}
