<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = Category::latest()->get();

        return view('backend.layouts.category.index', compact('categories'));
    }



    public function create()
    {
        return view('backend.layouts.category.create');
    }

    public function categoryStore(Request $request)
    {
        // Validation
        $request->validate([
            'name'         => 'required|string|max:255',
            'title'        => 'required|string',
            'short_desc'   => 'required|string',

        ]);
        // dd($request->all());

        $categories = new Category();
        $categories->name               = $request->name;
        $categories->title              = $request->title;
        $categories->short_desc         = $request->short_desc;
        $categories->status             = true;

        if ($request->hasFile('image_url')) {

            // old delete
            if ($categories->image_url && file_exists(public_path($categories->image_url))) {
                unlink(public_path($categories->image_url));
            }
            $file = $request->file('image_url');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/category'), $filename);
            $categories->image_url = 'uploads/category/' . $filename;
        }

        $categories->save();

        ToastMagic::success('Content Category Created Successfully');

        return redirect()->route('category.index');
    }

    public function categoryEdit($id)
    {
        $category = Category::findOrFail($id);

        return view('backend.layouts.category.edit', compact('category'));
    }

    public function categoryUpdate(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        // Validation
        $request->validate([
            'name'       => 'required|string|max:255',
            'title'      => 'required|string|max:255',
            'short_desc' => 'nullable|string',

        ]);

        $category->name               = $request->name;
        $category->title              = $request->title;
        $category->short_desc         = $request->short_desc;
        $category->status             = true;

        if ($request->hasFile('image_url')) {
            if ($category->image_url && file_exists(public_path($category->image_url))) {
                unlink(public_path($category->image_url));
            }
            $file = $request->file('image_url');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/category'), $filename);
            $category->image_url = 'uploads/category/' . $filename;
        }
        $category->save();

        ToastMagic::success('Category updated successfully');
        return redirect()->route('category.index');
    }

    public function status($id)
    {
        $data = Category::findOrFail($id);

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


    public function categoryDelete($id)
    {
        $category = Category::findOrFail($id);

        // image delete
        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        $category->delete();

        ToastMagic::success('Category deleted successfully');

        return redirect()->route('category.index');
    }
}
