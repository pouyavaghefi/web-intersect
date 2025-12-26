<?php

namespace App\Http\Controllers\FileManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class TrashController extends Controller
{
    public function trashIndex()
    {
        $userId = Auth::id();

        $privateFiles = DB::table('user_private_files')
            ->where('upf_uploader_id', $userId)
            ->whereNotNull('deleted_at') // Only trashed files
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('services.file-manager.trashes', compact('privateFiles'));
    }

    // Restore a single file
    public function restore($id)
    {
        $userId = Auth::id();

        $updated = DB::table('user_private_files')
            ->where('upf_id', $id)
            ->where('upf_uploader_id', $userId)
            ->update(['deleted_at' => null]);

        if ($updated) {
            return redirect()->back()->with([
                'message' => 'File restored successfully!',
                'type' => 'success'
            ]);
        }

        return redirect()->back()->with([
            'message' => 'File not found or access denied.',
            'type' => 'error'
        ]);
    }

    // Restore multiple files via GET (selected_files[])
    public function restoreMultiple(Request $request)
    {
        $fileIds = $request->input('selected_files', []);
        $userId = Auth::id();

        if (empty($fileIds)) {
            return redirect()->back()->with([
                'message' => 'No files selected.',
                'type' => 'warning'
            ]);
        }

        $updated = DB::table('user_private_files')
            ->whereIn('upf_id', $fileIds)
            ->where('upf_uploader_id', $userId)
            ->update(['deleted_at' => null]);

        return redirect()->back()->with([
            'message' => $updated ? 'Selected files restored!' : 'No files restored.',
            'type' => $updated ? 'success' : 'error'
        ]);
    }

    // Delete multiple permanently
    public function deleteMultiple(Request $request)
    {
        $fileIds = $request->input('selected_files', []);
        $userId = Auth::id();

        if (empty($fileIds)) {
            return redirect()->back()->with([
                'message' => 'No files selected.',
                'type' => 'warning'
            ]);
        }

        $deleted = DB::table('user_private_files')
            ->whereIn('upf_id', $fileIds)
            ->where('upf_uploader_id', $userId)
            ->delete(); // permanent delete

        return redirect()->back()->with([
            'message' => $deleted ? 'Selected files deleted permanently!' : 'No files deleted.',
            'type' => $deleted ? 'success' : 'error'
        ]);
    }
}
