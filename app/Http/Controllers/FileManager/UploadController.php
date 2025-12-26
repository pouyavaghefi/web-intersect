<?php
namespace App\Http\Controllers\FileManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\URL;
use App\Events\ActivityLogged;

class UploadController extends Controller
{
    // Show upload page
    public function create()
    {
        return view('services.file-manager.upload');
    }

    // List uploaded files with pagination
    public function index()
    {
        $privateFiles = DB::table('user_private_files')
            ->leftJoin('file_shares', function ($join) {
                $join->on('user_private_files.upf_id', '=', 'file_shares.file_id')
                    ->where(function ($q) {
                        $q->whereNull('file_shares.expires_at')
                            ->orWhere('file_shares.expires_at', '>', now());
                    });
            })
            ->where('user_private_files.upf_uploader_id', auth()->id())
            ->select(
                'user_private_files.*',
                'file_shares.token as share_token'
            )
            ->paginate(20);

        return view('services.file-manager.uploaded', compact('privateFiles'));
    }

    // Upload a new file
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
        ]);

        try {
            $user = auth()->user();
            $userId = $user->id;

            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            $mime = $file->getMimeType();
            $size = $file->getSize();

            // Duplicate check
            $duplicate = DB::table('user_private_files')
                ->where('upf_uploader_id', $userId)
                ->where('upf_uploaded_as', $originalName)
                ->where('upf_type', $extension)
                ->whereNull('deleted_at')
                ->exists();

            if ($duplicate) {
                return redirect()->back()->withErrors([
                    'error' => 'A file with the same name and format already exists.'
                ]);
            }

            $uniqueName = Str::uuid()->toString() . '.' . $extension;

            Storage::disk('local')->putFileAs(
                "private/file-manager/{$userId}/{$extension}",
                $file,
                $uniqueName
            );

            $storagePath = "file-manager/{$userId}/{$extension}/{$uniqueName}";

            DB::table('user_private_files')->insert([
                'upf_object_id'       => 0,
                'upf_object_type_id'  => 1,
                'upf_path'            => $storagePath,
                'upf_uploaded_as'     => $originalName,
                'upf_dimension'       => null,
                'upf_option'          => null,
                'upf_type'            => $extension,
                'upf_mime_type'       => $mime,
                'upf_relation_type'   => null,
                'upf_file_name'       => $uniqueName,
                'upf_file_hash'       => hash_file('sha256', $file->getRealPath()),
                'upf_size'            => $size,
                'upf_uploader_id'     => $userId,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);

            event(new ActivityLogged('uploaded file', $user, null, 'Uploaded file: ' . $originalName));

            return redirect()->route('file-manager.uploaded')->with([
                'message' => "File uploaded successfully: {$storagePath}",
                'title' => "Uploaded!",
                'type' => "success"
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        }
    }

    // Delete permanently
    public function destroy($fileId)
    {
        $file = DB::table('user_private_files')
            ->where('upf_id', $fileId)
            ->where('upf_uploader_id', Auth::id())
            ->first();

        if (!$file) {
            return redirect()->back()->with([
                'message' => 'File not found or access denied.',
                'title'   => 'Error',
                'type'    => 'error'
            ]);
        }

        // Delete physical file
        if (Storage::disk('private')->exists($file->upf_path)) {
            Storage::disk('private')->delete($file->upf_path);
        }

        DB::table('user_private_files')->where('upf_id', $fileId)->delete();

        event(new ActivityLogged(
            'deleted file permanently',
            Auth::user(),
            null,
            "Permanently deleted file: {$file->upf_uploaded_as}"
        ));

        return redirect()->back()->with([
            'message' => "File deleted permanently",
            'title'   => "Deleted!",
            'type'    => "error"
        ]);
    }

    // Move to trash (soft delete)
    public function trash($fileId)
    {
        $file = DB::table('user_private_files')
            ->where('upf_id', $fileId)
            ->where('upf_uploader_id', Auth::id())
            ->first();

        if (!$file) {
            return redirect()->back()->with([
                'message' => 'File not found or access denied.',
                'title'   => 'Error',
                'type'    => 'error'
            ]);
        }

        DB::table('user_private_files')->where('upf_id', $fileId)->update([
            'deleted_at' => now(),
            'updated_at' => now(),
        ]);

        event(new ActivityLogged(
            'trashed file',
            Auth::user(),
            null,
            "Moved file to trash: {$file->upf_uploaded_as}"
        ));

        return redirect()->back()->with([
            'message' => "File moved to trash successfully",
            'title'   => "Trashed!",
            'type'    => "warning"
        ]);
    }

    // Rename file
    public function rename(Request $request, $fileId)
    {
        $request->validate([
            'upf_uploaded_as' => 'required|string|max:255',
        ]);

        $fileRecord = DB::table('user_private_files')
            ->where('upf_id', $fileId)
            ->where('upf_uploader_id', Auth::id())
            ->first();

        if (!$fileRecord) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        $oldName = $fileRecord->upf_uploaded_as;
        $newName = $request->upf_uploaded_as;

        DB::table('user_private_files')->where('upf_id', $fileId)->update([
            'upf_uploaded_as' => $newName,
            'updated_at'      => now(),
        ]);

        event(new ActivityLogged(
            'renamed file',
            Auth::user(),
            null,
            "Renamed file from '{$oldName}' to '{$newName}'"
        ));

        return response()->json(['success' => true, 'message' => 'File name updated successfully']);
    }

    // Download file
    public function download($hash)
    {
        $file = DB::table('user_private_files')
            ->where('upf_file_hash', $hash)
            ->where('upf_uploader_id', auth()->id())
            ->firstOrFail();

        abort_unless(Storage::disk('private')->exists($file->upf_path), 404);

        $name = $file->upf_uploaded_as ?? basename($file->upf_path);

        return response()->streamDownload(function () use ($file) {
            echo Storage::disk('private')->readStream($file->upf_path);
        }, $name, [
            'Content-Type' => Storage::disk('private')->mimeType($file->upf_path) ?: 'application/octet-stream',
        ]);
    }

    // View file inline
    public function view($hash)
    {
        $file = DB::table('user_private_files')
            ->where('upf_file_hash', $hash)
            ->where('upf_uploader_id', auth()->id())
            ->firstOrFail();

        abort_unless(Storage::disk('private')->exists($file->upf_path), 404);

        return Storage::disk('private')->response($file->upf_path, $file->upf_uploaded_as, [
            'Content-Type'        => $file->upf_mime_type,
            'Content-Disposition' => 'inline',
        ]);
    }

    public function deleteMultiple(Request $request)
    {
        $fileIds = $request->query('selected_files', []);

        if (empty($fileIds)) {
            return redirect()->back()->with([
                'message' => 'No files selected.',
                'type' => 'warning'
            ]);
        }

        $validFiles = DB::table('user_private_files')
            ->whereIn('upf_id', $fileIds)
            ->where('upf_uploader_id', auth()->id())
            ->pluck('upf_id')
            ->toArray();

        if (empty($validFiles)) {
            return redirect()->back()->with([
                'message' => 'Selected files not found or access denied.',
                'type' => 'error'
            ]);
        }

        // Soft delete: move to trash
        DB::table('user_private_files')
            ->whereIn('upf_id', $validFiles)
            ->update(['deleted_at' => now()]);

        return redirect()->back()->with([
            'message' => 'Selected files have been moved to trash!',
            'type' => 'success'
        ]);
    }




}
