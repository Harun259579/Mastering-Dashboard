<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PlayFolder;
use Illuminate\Http\Request;

class PlayListFolderController extends Controller
{
    public function folderCreate(Request $request)
    {
        $user = $request->user();

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            // 'cover_image' => 'nullable|image|max:2048',
        ]);

        $folder = PlayFolder::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'cover_image' => $request->cover_image ?? null,

        ]);

        $playFolders = PlayFolder::where('user_id', $user->id)
            ->select('id', 'name', 'cover_image')
            ->get();

        if ($playFolders->isEmpty()) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'No active Folders found.',
                'data' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Folder created successfully.',
            'folders' => $playFolders,
        ], 200);
    }

    public function folderFetch(Request $request)
    {
        $user = $request->user();

        $playFolders = PlayFolder::where('user_id', $user->id)
            ->select('id', 'name', 'cover_image')
            ->get();

        if ($playFolders->isEmpty()) {
            return response()->json([
                'code' => 404,
                'message' => 'No folders found.',
                'folders' => [],
            ], 404);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Folders fetched successfully.',
            'folders' => $playFolders,
        ], 200);
    }
}
