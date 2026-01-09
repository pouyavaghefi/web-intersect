<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileManager\UploadController;
use App\Http\Controllers\FileManager\GroupController;
use App\Http\Controllers\FileManager\TrashController;
use App\Http\Controllers\FileManager\FileManagerController;

Route::get('/file-manager/public/{hash}', [FileManagerController::class, 'publicView'])
    ->name('file-manager.public')
    ->middleware('signed');

Route::prefix('file-manager')->name('file-manager.')->middleware('auth')->group(function() {

    // Upload routes
    Route::get('upload', [UploadController::class, 'create'])->name('upload');
    Route::post('upload', [UploadController::class, 'store'])->name('upload.post');
    Route::get('uploaded', [UploadController::class, 'index'])->name('uploaded');
    Route::delete('{fileId}', [UploadController::class, 'destroy'])->name('delete');
    Route::post('{fileId}/trash', [UploadController::class, 'trash'])->name('trash');
    Route::post('{fileId}/rename', [UploadController::class, 'rename'])->name('rename');
    Route::get('download/{hash}', [UploadController::class, 'download'])->name('download');
    Route::get('view/{hash}', [UploadController::class, 'view'])->name('view');
    Route::post('{id}/share', [FileManagerController::class, 'share'])->name('share');
    Route::get('/share/{token}', [FileManagerController::class, 'publicView'])->name('share.view');

    // Group routes
    Route::get('groups/list', [GroupController::class, 'indexGroup'])->name('groups.index');
    Route::get('groups', [GroupController::class, 'index'])->name('groups');
    Route::get('groups/new', [GroupController::class, 'newGroup'])->name('groups.new');
    Route::post('groups/store', [GroupController::class, 'store'])->name('groups.store');
    Route::post('{fileId}/assign-group', [GroupController::class, 'assignFile'])->name('group.assign');
    Route::get('groups/{id}', [GroupController::class, 'showGroupItems'])->name('group.items');
    Route::post('groups/{id}/upload', [GroupController::class, 'groupUpload'])->name('group.upload');
    Route::delete('groups/{file_id}/{group_id}', [GroupController::class, 'removeFileFromGroup'])->name('group.remove');

    Route::get('delete-multiple', [UploadController::class, 'deleteMultiple'])->name('delete-multiple');

    Route::get('trashes', [TrashController::class, 'trashIndex'])->name('trashes.trash-page');
    Route::get('trashes/restore-multiple', [TrashController::class, 'restoreMultiple'])->name('trashes.restore-multiple');
    Route::delete('trashes/delete-multiple', [TrashController::class, 'deleteMultiple'])->name('trashes.delete-multiple');
    Route::post('trashes/restore/{id}', [TrashController::class, 'restore'])->name('trashes.restore');


    // Additional pages
    Route::get('home', function () {
        return view('services.file-manager.index');
    })->name('home');

    Route::get('demo', function () {
        return view('services.file-manager.index');
    })->name('demo');
});

// Logout route
Route::get('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logoutOfFiles');
