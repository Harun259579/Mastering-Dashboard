<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\PlayFolder;
use Illuminate\Http\Request;

class PlayContentFolderController extends Controller
{
    public function addContentToFolder(Request $request, $folder_id, $content_id)
    {
        $user = $request->user();
        $folder = PlayFolder::where('id', $folder_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $content = Content::findOrFail($content_id);

        if (!$folder->contents()->where('content_id', $content_id)->exists()) {
            $folder->contents()->attach($content_id);
        }

        return response()->json([
            'status'  => true,
            'code'    => 200,
            'message' => 'Content added to folder',
        ]);
    }

    public function removeContentsFromFolder(Request $request, $folder_id)
    {
        $user = $request->user();

        // folder validation
        $folder = PlayFolder::where('id', $folder_id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $content_ids = $request->input('content_ids');

        if (!is_array($content_ids)) {
            $content_ids = [$content_ids];
        }

        $valid_ids = Content::whereIn('id', $content_ids)->pluck('id')->toArray();

        $folder->contents()->detach($valid_ids);

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Content(s) removed from folder successfully',
        ]);
    }
}
