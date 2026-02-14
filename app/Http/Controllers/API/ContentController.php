<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Content;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function categoryData()
    {
        $categories = Category::where('status', 'active')
            ->select('id', 'name', 'title', 'image_url')
            ->get();

        if ($categories->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No active categories found.',
                'data' => [],
                'code' => 404
            ], 404);
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Categories fetched successfully.',
            'categories' => $categories,
        ], 200);
    }



    // Category wise content
    public function categoryContents($id)
    {
        $contents = Content::with(['category:id,name,title,short_desc'])
            ->where('category_id', $id)
            ->whereNull('user_id')
            ->whereNull('visibility')
            ->where('status', 'active')
            ->select('id', 'name', 'content', 'audio', 'cover_url', 'duration', 'category_id')
            ->get();

        if ($contents->isEmpty()) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'No content found for this category.',
                'data' => [],
            ]);
        }

        $categoryData = $contents->first()->category ?? null;

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Contents fetched successfully.',
            'category' => $categoryData,
            'content' => $contents,
        ]);
    }

    // Category wise content Index
    public function categoryContentsIndex(Request $request)
    {
        $user = $request->user();

        $contents = Content::with(['category:id,name,title,short_desc,image_url'])
            ->whereNull('user_id')
            ->whereNull('visibility')
            ->where('status', 'active')
            ->select('id', 'name', 'content', 'audio', 'cover_url', 'duration', 'category_id')
            ->get();

        $praivetContents = Content::with(['category:id,name,title,short_desc,image_url'])
            ->where('user_id', $user->id)
            ->where('visibility', 'private')
            ->where('status', 'active')
            ->select('id', 'name', 'content', 'audio', 'cover_url', 'duration', 'category_id')
            ->get();

        $publicContents = Content::with(['category:id,name,title,short_desc,image_url'])
            ->where('visibility', 'public')
            ->where('status', 'active')
            ->select('id', 'name', 'content', 'audio', 'cover_url', 'duration', 'category_id', 'user_id')
            ->get();

        if ($contents->isEmpty()) {
            return response()->json([
                'status' => false,
                'code' => 404,
                'message' => 'No content found.',
                'data' => [],
            ]);
        }

        // grouped by category name
        $grouped = $contents->groupBy(function ($item) {
            return $item->category ? $item->category->name : 'Uncategorized';
        });

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Contents fetched successfully.',
            'content' => $grouped,
            'private-content' => $praivetContents,
            'public_contents' => $publicContents,
        ]);
    }

}
