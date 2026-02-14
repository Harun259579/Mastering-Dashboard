<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class FavoriteContentController extends Controller
{
    /// user store content favorite
    public function favoriteStore(Request $request, $id)
    {
        $user = $request->user();
        $content = Content::findOrFail($id);

        if ($user->favoriteContents()->where('content_id', $id)->exists()) {
            $user->favoriteContents()->detach($id);

            return response()->json([
                'status'  => true,
                'message' => 'Content unliked'
            ]);
        }

        $user->favoriteContents()->attach($id);

        return response()->json([
            'status'  => true,
            'code'    => 200,
            'message' => 'Content favorited',
        ]);
    }

    /// user wise favorited contents
    public function myFavoritedContents(Request $request)
    {
        $user = $request->user();

        $favoritedContents = $user->favoriteContents()
            ->with('category:id,name')
            ->where('status', 'active')
            ->get();

        return response()->json([
            'status'  => true,
            'code'    => 200,
            'message' => 'My Content favorited Fetch',
            'data'    => $favoritedContents,
        ]);
    }
}
