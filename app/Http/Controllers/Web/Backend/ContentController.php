<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use App\Models\Content;
use App\Models\User;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function index()
    {
        $contents = Content::latest()->get();

        return view('backend.layouts.content.index', compact('contents'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        $users = User::where('role', 'user')->get();


        return view('backend.layouts.content.create', compact('categories', 'users'));
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'content'     => 'required|string',
            'audio'       => 'required|mimes:mp3,wav,ogg|max:10240',
            'cover_url'   => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $contents = new Content();
        $contents->category_id       = $request->category_id;
        $contents->user_id           = $request->user_id;
        $contents->name              = $request->name;
        $contents->content           = $request->content;
        $contents->duration          = $request->duration;
        $contents->visibility        = $request->visibility;
        $contents->status            = true;

        if ($request->hasFile('cover_url')) {

            // old delete
            if ($contents->imagcover_url_url && file_exists(public_path($contents->cover_url))) {
                unlink(public_path($contents->cover_url));
            }
            $file = $request->file('cover_url');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/content'), $filename);
            $contents->cover_url = 'uploads/content/' . $filename;
        }

        // Audio Upload
        if ($request->hasFile('audio')) {
            $audioFile = $request->file('audio');
            $audioName = time() . '_' . uniqid() . '.' . $audioFile->getClientOriginalExtension();
            $audioFile->move(public_path('uploads/audio'), $audioName);
            $contents->audio = 'uploads/audio/' . $audioName;

            // JS duration save
            $contents->duration = $request->duration; // now will have value
        }


        $contents->save();

        ToastMagic::success('Content Created Successfully');

        return redirect()->route('admin.content.index');
    }

    public function edit($id)
    {
        $content    = Content::findOrFail($id);
        $categories = Category::all();
        $users      = User::where('role', 'user')->get();

        return view('backend.layouts.content.edit', compact('content', 'categories', 'users'));
    }

    public function update(Request $request, $id)
    {
        $contents = Content::findOrFail($id);

        // Validation
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'content'     => 'required|string',
            'audio'       => 'nullable|mimes:mp3,wav,ogg|max:10240',
            'cover_url'   => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'duration'    => 'required|integer|min:1',
        ]);

        $contents->category_id = $request->category_id;
        $contents->user_id     = $request->user_id;
        $contents->name        = $request->name;
        $contents->content     = $request->content;
        $contents->duration    = $request->duration;
        $contents->visibility  = $request->visibility;

        // Cover Image Upload
        if ($request->hasFile('cover_url')) {
            if ($contents->cover_url && file_exists(public_path($contents->cover_url))) {
                unlink(public_path($contents->cover_url));
            }
            $file = $request->file('cover_url');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/content'), $filename);
            $contents->cover_url = 'uploads/content/' . $filename;
        }

        // Audio Upload
        if ($request->hasFile('audio')) {
            if ($contents->audio && file_exists(public_path($contents->audio))) {
                unlink(public_path($contents->audio));
            }
            $audioFile = $request->file('audio');
            $audioName = time() . '_' . uniqid() . '.' . $audioFile->getClientOriginalExtension();
            $audioFile->move(public_path('uploads/audio'), $audioName);
            $contents->audio = 'uploads/audio/' . $audioName;
        }

        $contents->save();

        ToastMagic::success('Content updated Successfully');

        return redirect()->route('admin.content.index');
    }

    public function status($id)
    {
        $data = Content::findOrFail($id);

        if ($data->status == 'active') {
            $data->status = 'inactive';
            $message = 'Unpublished Successfully.';
        } else {
            $data->status = 'active';
            $message = 'Published Successfully.';
        }

        $data->save();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ]);
    }

    public function contentDelete($id)
    {
        $content = Content::findOrFail($id);

        if ($content->cover_url && file_exists(public_path($content->cover_url))) {
            unlink(public_path($content->cover_url));
        }

        if ($content->audio && file_exists(public_path($content->audio))) {
            unlink(public_path($content->audio));
        }

        $content->delete();

        ToastMagic::success('Content deleted successfully');

        return redirect()->route('admin.content.index');
    }
}
