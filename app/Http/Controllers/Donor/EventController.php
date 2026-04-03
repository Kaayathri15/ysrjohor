<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Donor;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        // Get upcoming events
        $upcoming_events = Event::where('start_date', '>=', now())
            ->where('status', 'published')
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        // Get past events
        $past_events = Event::where('start_date', '<', now())
            ->where('status', 'published')
            ->orderBy('start_date', 'desc')
            ->limit(6)
            ->get();

        return view('donor.events.index', compact('upcoming_events', 'past_events'));
    }

    public function show(Event $event)
    {
        $user = Auth::user();
        $donor = $user->donor;

        if (!$donor) {
            return redirect()->route('donor.profile.create')
                ->with('error', 'Please complete your donor profile first.');
        }

        return view('donor.events.show', compact('event'));
    }
}


