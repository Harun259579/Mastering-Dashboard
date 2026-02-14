<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Faqs;
use App\Models\SuggestStory;
use Yajra\DataTables\Facades\DataTables;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;

class FaqsController extends Controller
{
    public function index()
    {
        $faqs = Faqs::get();

        return view('backend.layouts.faqs.index', compact('faqs'));
    }

    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'question'       => 'required|string|max:255',
            'answer'         => 'required|string|max:255',
        ]);

        $faqs                       = new Faqs();
        $faqs->question             = $request->question;
        $faqs->answer               = $request->answer;
        $faqs->save();

        ToastMagic::success('Faqs Added Successfully');

        return redirect()->route('admin.faqs.index');
    }

    public function edit($id)
    {
        $faq  = Faqs::findOrFail($id);
        $faqs = Faqs::latest()->get();

        return view('backend.layouts.faqs.edit', compact('faq', 'faqs'));
    }


    public function update(Request $request, $id)
    {
        $faq = Faqs::findOrFail($id);

        // Validation
        $request->validate([
            'question'       => 'required|string|max:255',
            'answer'         => 'required|string|max:255',
        ]);

        $faq->question             = $request->question;
        $faq->answer               = $request->answer;

        $faq->save();

        ToastMagic::success('FAQ updated successfully');

        return redirect()->route('admin.faqs.index');
    }

    public function delete($id)
    {
        $faq = Faqs::findOrFail($id);

        $faq->delete();

        ToastMagic::success('FAQs deleted Successfully');

        return redirect()->route('admin.faqs.index');
    }


    // user suggest message
    public function suggestMessage(Request $request)
    {
        if ($request->ajax()) {

            $messages = SuggestStory::with('user')->latest();

            return DataTables::of($messages)
                ->addIndexColumn()

                ->addColumn('name', fn($msg) => $msg->user->name ?? '-')
                ->addColumn('email', fn($msg) => $msg->user->email ?? '-')
                ->addColumn('phone', fn($msg) => $msg->user->phone ?? '-')
                ->addColumn('content', fn($msg) => $msg->content)

                ->editColumn('created_at', function ($msg) {
                    return optional($msg->created_at)->format('d M Y, h:i A');
                })

                ->addColumn('action', function ($msg) {
                    $deleteUrl = route('user.suggest.message.delete', $msg->id);

                    $viewBtn = '<button 
                    class="btn btn-sm btn-outline-info view-message"
                    data-message="' . e($msg->content) . '">
                    View
                </button>';

                    return '
                <div class="d-flex justify-content-center gap-2">
                    <form action="' . $deleteUrl . '" method="POST" class="delete-form">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                    ' . $viewBtn . '
                </div>';
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.layouts.suggestMsg.message');
    }

    public function messageDelete($id)
    {
        $message = SuggestStory::findOrFail($id);

        $message->delete();

        ToastMagic::success('Message deleted Successfully');

        return redirect()->route('user.suggest.message');
    }
}
