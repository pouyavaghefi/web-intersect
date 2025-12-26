<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class FileManagerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        View::composer('*', function ($view) {

            $userId = Auth::id();
            $stats = [
                'images' => ['count' => 0, 'size' => 0],
                'videos' => ['count' => 0, 'size' => 0],
                'documents' => ['count' => 0, 'size' => 0],
                'other' => ['count' => 0, 'size' => 0],
                'trash' => ['count' => 0, 'size' => 0], // added trash
            ];

            if ($userId) {
                // Active files
                $files = DB::table('user_private_files')
                    ->where('upf_uploader_id', $userId)
                    ->whereNull('deleted_at')
                    ->get(['upf_type', 'upf_mime_type', 'upf_size']);

                foreach ($files as $file) {
                    $size = (int) ($file->upf_size ?? 0);
                    $type = strtolower($file->upf_type ?? '');
                    $mime = strtolower($file->upf_mime_type ?? '');

                    if (in_array($type, ['png','jpg','jpeg','gif','bmp','webp']) || str_contains($mime, 'image')) {
                        $stats['images']['count']++;
                        $stats['images']['size'] += $size;
                    } elseif (in_array($type, ['mp4','avi','mov','mkv','webm']) || str_contains($mime, 'video')) {
                        $stats['videos']['count']++;
                        $stats['videos']['size'] += $size;
                    } elseif (in_array($type, ['pdf','doc','docx','xls','xlsx','ppt','pptx','txt']) || str_contains($mime, 'application')) {
                        $stats['documents']['count']++;
                        $stats['documents']['size'] += $size;
                    } else {
                        $stats['other']['count']++;
                        $stats['other']['size'] += $size;
                    }
                }

                // Trash files
                $trashFiles = DB::table('user_private_files')
                    ->where('upf_uploader_id', $userId)
                    ->whereNotNull('deleted_at')
                    ->get(['upf_size']);

                foreach ($trashFiles as $file) {
                    $stats['trash']['count']++;
                    $stats['trash']['size'] += (int) ($file->upf_size ?? 0);
                }
            }

            // Convert bytes to human-readable
            foreach ($stats as $key => $value) {
                $sizeBytes = $value['size'];
                if ($sizeBytes >= 1024*1024*1024) {
                    $stats[$key]['sizeDisplay'] = round($sizeBytes / 1024 / 1024 / 1024, 2) . ' GB';
                } elseif ($sizeBytes >= 1024*1024) {
                    $stats[$key]['sizeDisplay'] = round($sizeBytes / 1024 / 1024, 2) . ' MB';
                } elseif ($sizeBytes >= 1024) {
                    $stats[$key]['sizeDisplay'] = round($sizeBytes / 1024, 2) . ' KB';
                } else {
                    $stats[$key]['sizeDisplay'] = $sizeBytes . ' B';
                }
            }

            $view->with('fileStats', $stats);
        });
    }
}
