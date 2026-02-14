<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SuggestStory;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class SuggestStoryController extends Controller
{
    public function suggestStory(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $suggestion = SuggestStory::create([
            'user_id' => $user->id,
            'content' => $request->content,
        ]);

        return response()->json([
            'status'  => true,
            'code'    => 200,
            'message' => 'Suggestion submitted successfully.',
            'data'    => $suggestion,
        ], 200);
    }
}
