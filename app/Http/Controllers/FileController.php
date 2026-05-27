<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function index()
    {
        $files = File::where('user_id', auth()->id())->latest()->get();
        return view('files.index', compact('files'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $tenantId = tenant()->getTenantKey();
        $directory = storage_path('app/tenant_' . $tenantId);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $uploadedFile = $request->file('file');
        $filename = uniqid() . '_' . time() . '.' . $uploadedFile->getClientOriginalExtension();
        $uploadedFile->move($directory, $filename);

        File::create([
            'user_id'       => auth()->id(),
            'filename'      => $filename,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'size'          => $uploadedFile->getSize() ?: filesize($directory . '/' . $filename),
            'mime_type'     => $uploadedFile->getClientMimeType(),
        ]);

        return redirect()->back()->with('success', 'File uploaded successfully.');
    }

    public function destroy(File $file)
    {
        abort_unless($file->user_id === auth()->id(), 403);

        $tenantId = tenant()->getTenantKey();
        $path = storage_path('app/tenant_' . $tenantId . '/' . $file->filename);

        if (file_exists($path)) {
            unlink($path);
        }

        $file->delete();

        return redirect()->back()->with('success', 'File deleted successfully.');
    }

    public function download(File $file)
    {
        abort_unless($file->user_id === auth()->id(), 403);

        $tenantId = tenant()->getTenantKey();
        $path = storage_path('app/tenant_' . $tenantId . '/' . $file->filename);

        abort_unless(file_exists($path), 404);

        return response()->download($path, $file->original_name);
    }
}
