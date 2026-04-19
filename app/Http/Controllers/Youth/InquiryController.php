<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('youth.inquiries.index', compact('inquiries'));
    }

    public function create()
    {
        return view('youth.inquiries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        Inquiry::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'unread'
        ]);

        return redirect()->route('youth.inquiries.index')->with('success', 'Inquiry sent successfully');
    }

    public function show(Inquiry $inquiry)
    {
        // Ensure user owns this inquiry
        if ($inquiry->user_id !== auth()->id()) {
            abort(403);
        }
        return view('youth.inquiries.show', compact('inquiry'));
    }

    public function edit(Inquiry $inquiry)
    {
        abort(404);
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        abort(404);
    }

    public function destroy(Inquiry $inquiry)
    {
        if ($inquiry->user_id !== auth()->id()) {
            abort(403);
        }
        $inquiry->delete();
        return redirect()->route('youth.inquiries.index')->with('success', 'Inquiry deleted');
    }
}