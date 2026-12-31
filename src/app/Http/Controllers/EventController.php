<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('events.index', ['events' => $events]);
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', ['event' => $event]);
    }

    public function reserve(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'people' => 'required|integer|min:1',
            'reserved_at' => 'required',
        ], [
            'name.required' => '名前を入れてください',
            'email.required' => 'メールを入れてください',
            'email.email' => 'メールの形が正しくありません',
            'people.required' => '人数を入れてください',
            'people.min' => '人数は1人以上にしてください',
            'reserved_at.required' => '日時を入れてください',
        ]);
        $event = Event::findOrFail($id);
        $reservation = new Reservation();
        $reservation->event_id = $event->id;
        $reservation->name = $request->input('name');
        $reservation->email = $request->input('email');
        $reservation->people = $request->input('people');
        $reservation->reserved_at = $request->input('reserved_at');
        $reservation->save();
        return redirect('/events/' . $event->id)->with('message', '予約を受け付けました');
    }
}
