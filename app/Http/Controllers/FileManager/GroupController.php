<?php
namespace App\Http\Controllers\FileManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Events\ActivityLogged;

class GroupController extends Controller
{
    public function index()
    {
        $fileGroups = DB::table('file_groups')
            ->where('file_groups.user_id', auth()->id())
            ->leftJoin('file_group_items', 'file_groups.id', '=', 'file_group_items.group_id')
            ->leftJoin('user_private_files', function ($join) {
                $join->on('file_group_items.file_id', '=', 'user_private_files.upf_id')
                    ->whereNull('user_private_files.deleted_at');
            })
            ->select(
                'file_groups.id',
                'file_groups.user_id',
                'file_groups.name',
                'file_groups.created_at',
                'file_groups.updated_at',
                DB::raw('COUNT(user_private_files.upf_id) as files_count')
            )
            ->groupBy(
                'file_groups.id',
                'file_groups.user_id',
                'file_groups.name',
                'file_groups.created_at',
                'file_groups.updated_at'
            )
            ->get();

        return view('services.file-manager.groups', compact('fileGroups'));
    }

    // List all groups (JSON for modal or API)
    public function indexGroup(Request $request)
    {
        $fileId = $request->query('file_id');
        $search = $request->query('search');

        $query = DB::table('file_groups')
            ->leftJoin('file_group_items', 'file_groups.id', '=', 'file_group_items.group_id')
            ->where('file_groups.user_id', auth()->id())
            ->groupBy('file_groups.id', 'file_groups.name')
            ->select(
                'file_groups.id',
                'file_groups.name',
                DB::raw('COUNT(DISTINCT file_group_items.file_id) AS file_count')
            );

        if ($fileId) {
            $query->leftJoin('file_group_items as assigned_items', function ($join) use ($fileId) {
                $join->on('file_groups.id', '=', 'assigned_items.group_id')
                    ->where('assigned_items.file_id', '=', $fileId);
            })->addSelect(DB::raw('MAX(CASE WHEN assigned_items.file_id IS NOT NULL THEN true ELSE false END) AS assigned'));
        } else {
            $query->addSelect(DB::raw('false AS assigned'));
        }

        if ($search) {
            $query->where('file_groups.name', 'like', "%{$search}%");
        }

        $groups = $query->get();
        return response()->json($groups);
    }


    // Create a new group
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:file_groups,name,NULL,id,user_id,' . Auth::id(),
        ]);

        $groupId = DB::table('file_groups')->insertGetId([
            'name'       => $request->name,
            'user_id'    => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $group = DB::table('file_groups')->where('id', $groupId)->first();

        event(new ActivityLogged(
            'created file group',
            Auth::user(),
            null,
            "Created new file group: '{$group->name}'"
        ));

        return redirect('file-manager/groups');
    }

    public function newGroup()
    {
        return view('services.file-manager.new-group');
    }

    // Assign a file to a group
    public function assignFile(Request $request, $fileId)
    {
        $groupIds = $request->input('group_ids', []);
        $userId = auth()->id();

        DB::table('file_group_items')->where('file_id', $fileId)->delete();

        foreach ($groupIds as $groupId) {
            DB::table('file_group_items')->insert([
                'file_id' => $fileId,
                'group_id' => $groupId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    // View all groups page (blade)
    public function showAll()
    {
        $fileGroups = DB::table('file_groups')
            ->where('user_id', auth()->id())
            ->get();

        return view('services.file-manager.groups', compact('fileGroups'));
    }

    // View items in a specific group
    public function showGroupItems($id)
    {
        $group = DB::table('file_groups')->where('id', $id)->first();

        if (!$group) {
            return redirect()->back()->with('message', 'Group not found');
        }

        $fileIds = DB::table('file_group_items')
            ->where('group_id', $id)
            ->pluck('file_id');

        $privateFiles = DB::table('user_private_files')
            ->whereIn('upf_id', $fileIds)
            ->where('upf_uploader_id', auth()->id())
            ->get();

        return view('services.file-manager.group_items', compact('privateFiles', 'group'));
    }

    public function removeFileFromGroup($file_id, $group_id)
    {
        DB::table('file_group_items')
            ->where('file_id', $file_id)
            ->where('group_id', $group_id)
            ->delete();

        return redirect()->back()->with('message', 'File removed from the group successfully!');
    }

    public function groupUpload(Request $request, $groupId)
    {
        $request->validate([
            'file' => 'required|file|max:51200', // max 50MB
        ]);

        $userId = Auth::id();
        $uploadedFile = $request->file('file');

        // Original name, extension, hash
        $originalName = $uploadedFile->getClientOriginalName();
        $extension = $uploadedFile->getClientOriginalExtension();
        $fileHash = md5(time() . $originalName . rand());
        $storedName = $fileHash . '.' . $extension;

        // Store file
        $path = $uploadedFile->storeAs('private_files', $storedName);

        // Insert into user_private_files including path and MIME type
        $fileId = DB::table('user_private_files')->insertGetId([
            'upf_uploader_id' => $userId,
            'upf_uploaded_as' => $originalName,
            'upf_file_hash' => $fileHash,
            'upf_type' => $extension,
            'upf_size' => $uploadedFile->getSize(),
            'upf_path' => $path,
            'upf_mime_type' => $uploadedFile->getMimeType(), // <--- add MIME type
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Link file to group
        DB::table('file_group_items')->insert([
            'group_id' => $groupId,
            'file_id' => $fileId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'File uploaded successfully',
            'file_id' => $fileId,
        ]);
    }
}
