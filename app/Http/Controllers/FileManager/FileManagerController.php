<?php

namespace App\Http\Controllers\FileManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Str;

class FileManagerController extends Controller
{
    public function sharedIndex()
    {
        $sharedFiles = DB::table('file_shares')
            ->join('user_private_files', 'file_shares.file_id', '=', 'user_private_files.upf_id')
            ->where('file_shares.user_id', auth()->id())
            ->select(
                'user_private_files.upf_uploaded_as',
                'file_shares.token',
                'file_shares.expires_at',
                'file_shares.created_at'
            )
            ->latest('file_shares.created_at')
            ->get();


    }
    public function publicView($token)
    {
        $share = DB::table('file_shares')
            ->where('token', $token)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->firstOrFail();

        $file = DB::table('user_private_files')
            ->where('upf_id', $share->file_id)
            ->firstOrFail();

        abort_unless(Storage::disk('private')->exists($file->upf_path), 404);

        return Storage::disk('private')->response(
            $file->upf_path,
            $file->upf_uploaded_as,
            [
                'Content-Type' => $file->upf_mime_type,
                'Content-Disposition' => 'inline',
            ]
        );
    }


    public function share($id)
    {
        $file = DB::table('user_private_files')
            ->where('upf_id', $id)
            ->where('upf_uploader_id', auth()->id())
            ->firstOrFail();

        $share = DB::table('file_shares')->insertGetId([
            'file_id'    => $file->upf_id,
            'user_id'    => auth()->id(),
            'token'      => Str::uuid(),
            'expires_at' => now()->addDay(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $token = DB::table('file_shares')->where('id', $share)->value('token');

        return response()->json([
            'success' => true,
            'url' => route('file-manager.share.view', $token)
        ]);
    }
}
