<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\SongRequest;
use Illuminate\Http\Request;

class RequestContentController extends Controller
{
    public function index()
    {
        $requests = SongRequest::latest()->get();


        return view('backend.layouts.requestCon.index', compact('requests'));
    }

    public function status($id)
    {
        $data = SongRequest::findOrFail($id);

        // only approve (one-way)
        $data->status = 'approved';
        $data->save();

        return response()->json([
            'success' => true,
            'message' => 'Approved Successfully.',
            'data'    => $data,
        ]);
    }
}
