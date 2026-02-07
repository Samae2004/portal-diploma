<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpPresentation\IOFactory; // For PPTX
use PhpOffice\PhpWord\IOFactory as WordIO; // For DOCX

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

    public function studentIndex(Request $request)
    {
        $search = $request->query('search');
        $forms = Form::where('audience', 'student')
            ->when($search, function($query, $search){
                return $query->where('original_filename', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.student.forms', compact('forms', 'search'));
    }

    public function teacherIndex(Request $request)
    {
        $search = $request->query('search');
        $forms = Form::where('audience', 'teacher')
            ->when($search, function($query, $search){
                return $query->where('original_filename', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.teacher.forms', compact('forms', 'search'));
    }
    

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // max 10MB
            'audience' => 'required|in:student,teacher',
        ]);

        $file = $request->file('file');
        $storedName = $file->store('forms', 'public');

        Form::create([
            'user_id' => auth()->id(), // store logged-in user ID
            'filename' => $storedName,
            'original_filename' => $file->getClientOriginalName(),
            'audience' => $request->audience,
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
            'audience' => 'required|in:student,teacher',
        ]);

        if ($request->hasFile('file')) {
            // delete old file
            Storage::disk('public')->delete($form->filename);

            $path = $request->file('file')->store('forms', 'public');
            $form->filename = $path;
            $form->original_filename = $request->file('file')->getClientOriginalName();
        }

        $form->user_id = auth()->id(); // update to the current user making changes
        $form->audience = $request->audience;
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

    public function convertToPdf($filename)
    {
        $inputPath = storage_path("app/public/{$filename}");
        $outputDir = storage_path("app/public/previews");

        // Ensure output folder exists
        if (!file_exists($outputDir)) {
            mkdir($outputDir, 0777, true);
        }

        // Delete previous PDF preview if exists
        $pdfPath = $outputDir . '/' . pathinfo($filename, PATHINFO_FILENAME) . '.pdf';
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

        // Full path to LibreOffice
        $soffice = '"C:\Program Files\LibreOffice\program\soffice.exe"';

        // Build command
        $cmd = "{$soffice} --headless --convert-to pdf --outdir \"{$outputDir}\" \"{$inputPath}\"";

        // Execute command
        exec($cmd, $output, $returnVar);

        if ($returnVar !== 0) {
            return response()->json([
                'success' => false,
                'message' => 'Conversion failed',
                'output' => $output,
                'return_var' => $returnVar
            ]);
        }

        // Return the PDF preview
        return redirect()->route('forms.preview', pathinfo($filename, PATHINFO_FILENAME) . '.pdf');
    }

    /**
     * Preview the generated PDF
     */
   public function preview($pdfFilename)
{
    $previewPath = storage_path("app/public/previews/{$pdfFilename}");
    $originalFile = storage_path("app/public/" . pathinfo($pdfFilename, PATHINFO_FILENAME));

    // Detect the original extension (docx, pptx, etc.)
    $extensions = ['docx', 'pptx', 'xlsx'];
    $found = false;
    foreach ($extensions as $ext) {
        if (file_exists($originalFile . '.' . $ext)) {
            $originalFile .= '.' . $ext;
            $found = true;
            break;
        }
    }

    if (!$found) {
        return abort(404, 'Original file not found.');
    }

    // If PDF doesn't exist, generate it
    if (!file_exists($previewPath)) {
        $outputDir = storage_path("app/public/previews");
        if (!file_exists($outputDir)) mkdir($outputDir, 0777, true);

        $soffice = '"C:\Program Files\LibreOffice\program\soffice.exe"';
        $cmd = "{$soffice} --headless --convert-to pdf --outdir \"{$outputDir}\" \"{$originalFile}\"";
        exec($cmd, $output, $returnVar);

        if ($returnVar !== 0 || !file_exists($previewPath)) {
            return abort(500, 'PDF conversion failed.');
        }
    }

    // Return PDF for inline display
    return response()->file($previewPath);
}

}


    

