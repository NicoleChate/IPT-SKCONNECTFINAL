<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function index()
    {
        $inquiries = Inquiry::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'reply' => 'required|string'
        ]);

        $inquiry->update([
            'reply' => $request->reply,
            'status' => 'replied',
            'replied_at' => now()
        ]);

        // Send email notification to youth
        Mail::send('emails.inquiry_reply', [
            'inquiry' => $inquiry,
            'user' => $inquiry->user
        ], function ($mail) use ($inquiry) {
            $mail->to($inquiry->user->email, $inquiry->user->name)
                ->subject('📨 Reply to your inquiry - SKConnect')
                ->replyTo('admin@skconnect.com', 'SKConnect Admin');
        });

        return redirect()->back()->with('success', 'Reply sent successfully! The youth will receive an email notification.');
    }
public function destroy(Inquiry $inquiry)
{
    $inquiry->delete();
    return redirect()->route('admin.inquiries.index')->with('success', 'Inquiry deleted successfully.');
}

}