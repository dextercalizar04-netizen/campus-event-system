<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RSVP;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class RSVPController extends Controller
{
    public function store(Request $request, Event $event)
    {
        RSVP::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'event_id' => $event->id
            ],
            [
                'status' => $request->status
            ]
        );

        return redirect()->back()->with('success', 'RSVP saved successfully!');
    }

    public function myRSVPs()
    {
        $rsvps = RSVP::with('event')->where('user_id', Auth::id())->get();
        return view('rsvps.index', compact('rsvps'));
    }
}
