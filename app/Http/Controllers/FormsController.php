<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Facades\Storage;

class FormsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $forms = Form::when($search, function($query, $search){
                return $query->where('original_filename', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.admin.forms', compact('forms', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $storedName = $file->store('forms', 'public');

        Form::create([
            'user_id' => auth()->id(), // store logged-in user ID
            'filename' => $storedName,
            'original_filename' => $file->getClientOriginalName(),
        ]);

        return redirect()->route('pages.admin.forms')
                         ->with('success', 'Form uploaded successfully!');
    }

    public function edit(Form $form)
    {
        return response()->json($form); // For AJAX edit
    }

    public function update(Request $request, Form $form)
    {
        $request->validate([
            'file' => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('file')) {
            // delete old file
            Storage::disk('public')->delete($form->filename);

            $path = $request->file('file')->store('forms', 'public');
            $form->filename = $path;
            $form->original_filename = $request->file('file')->getClientOriginalName();
        }

        $form->user_id = auth()->id(); // update to the current user making changes
        $form->save();

        return redirect()->route('pages.admin.forms')
                         ->with('success', 'Form updated successfully!');
    }

    public function destroy(Form $form)
    {
        Storage::disk('public')->delete($form->filename);
        $form->delete();

        return redirect()->back()->with('success', 'Form deleted successfully!');
    }

    public function download(Form $form)
    {
        return Storage::disk('public')->download($form->filename, $form->original_filename);
    }
}
