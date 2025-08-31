<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // Display all events
    public function index()
    {
        // $events = Event::all();
        // return view('events.index', compact('events'));

        $events  = Event::orderBy('date', 'desc')->get();
        return view('events.index', compact('events'));
    }


    public function latestEvents()
    {
        $events = Event::orderBy('date', 'desc')->take(4)->get();
        return view('welcome', ['events' => $events]);
    }

    // Show create event form
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        return view('events.create');
    }

    //store in database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        // Store Image in Public Folder
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        // Save Data in Database
        Event::create([
            'title' => $request->title,
            'image' => $imageName, // Store only filename
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return redirect()->route('events.index')->with('success', 'Event Created Successfully!');
    }
    // Show edit event form
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $event = Event::findOrFail($id);
        return view('events.edit', compact('event'));
    }

    // Update event
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $event = Event::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'required|string',
            'date'        => 'required|date',
        ]);

        // Handle file update
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('events', 'public');
            $event->image = $imagePath;
        }

        $event->update([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
        ]);

        return redirect()->route('events.index')->with('success', 'Event updated successfully!');
    }

    // Delete event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted successfully!');
    }

    // more.blade.php
    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.more', compact('event'));
    }
}
