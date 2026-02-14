<?php

namespace App\Http\Controllers\API;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    public function updateProfile(Request $request)
    {
        // Get authenticated user
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Unauthorized. Please log in first to update your profile.',
            ], 401);
        }

        // Validate input
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'phone'         => 'nullable|string|regex:/^\+?[0-9\s\-()]{7,15}$/',
            'address'       => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|string|max:255',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Update only User table fields
        $user->name = $request->input('name');
        $user->phone = $request->input('phone');
        $user->address = $request->input('address');
        $user->date_of_birth = $request->input('date_of_birth');

        // Avatar upload (optional)
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '_' . $avatar->getClientOriginalName();
            $avatar->move(public_path('uploads/avatars'), $avatarName);
            $user->avatar = $avatarName;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'status' => 200,
            'message' => 'Profile updated successfully.',
            'data' => [
                'name'          => $user->name,
                'email'         => $user->email,
                'phone'         => $user->phone,
                'address'       => $user->address,
                'date_of_birth' => $user->date_of_birth,
                'avatar'        => isset($avatarName) ? url('uploads/avatars/' . $avatarName) : null,
            ],
        ]);
    }


    public function uploadAvatar(Request $request)
    {
        // Get the authenticated user
        $user = auth()->user();

        // Validate the avatar file
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ]);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Generate a unique name using the user's ID and timestamp
            $avatarName = 'user-' . $user->id . '-' . time();

            // Call the Helper::fileUpload method
            $avatar = Helper::fileUpload(
                $request->file('avatar'),
                'user-avatar',
                $avatarName
            );

            // Save the avatar path to the user's profile
            $user->avatar = $avatar; // Assuming 'avatar' is a column in the users table
            $user->save();

            return response()->json([
                'success' => true,
                'status' => 200,
                'message' => 'Avatar updated successfully.',
                'avatar_url' => url($avatar),
            ]);
        }

        return response()->json([
            'success' => false,
            'status' => 400,
            'message' => 'No avatar file uploaded.',
        ]);
    }


    public function getProfile()
    {
        // Get the authenticated user
        $user = auth('api')->user();

        // Check if the user is authenticated
        if (!$user) {
            return response()->json([
                'status' => false,
                'code' => 401,
                'message' => 'Unauthorized. Please log in first to access your profile.',
            ], 401);
        }

        // Fetch user details

        return response()->json([
            'success' => true,
            'status' => 200,
            'userdata' => [
                'id'            => $user->id,
                'name'          => $user->name,
                'email'         => $user->email,
                'phone'         => $user->phone,
                'avatar'        => $user->avatar,
                'date_of_birth' => $user->date_of_birth,
            ],
        ]);
    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();

        $user->delete();

        Auth::logout();
        return response()->json([
            'status' => true,
            'code' => 401,
            'message' => 'Your account has been deleted permanently.',
        ], 401);
    }
}
