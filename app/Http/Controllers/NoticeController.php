<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class NoticeController extends Controller
{


    public function index()
    {
        // $notices = Notice::all();
        // return view('notices.index', ['notices' => $notices]);
        $notices = Notice::orderBy('date', 'desc')->get();
        return view('notices.index', compact('notices'));
    }

    public function latestNotices()
    {
        $notices = Notice::orderBy('date', 'desc')->take(4)->get();
        return view('welcome', ['notices' => $notices]);
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        return view('notices.create');
    }



    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        Notice::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return redirect()->route('notices.index')->with('success', 'Notice added successfully!');
    }

    // Show edit notice form
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $notice = Notice::findOrFail($id);
        return view('notices.edit', compact('notice'));
    }

    //Update
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $notice = Notice::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
        ]);

        $notice->update([
            'title'       => $request->title,
            'description' => $request->description,
            'date'        => $request->date,
        ]);
        


        return redirect()->route('notices.index')->with('success', 'Notice updated successfully!');
    }

    // Delete notice
    public function destroy($id)
    {
         $notice  = Notice::findOrFail($id);
         $notice ->delete();

        return redirect()->route('notices.index')->with('success', 'notice deleted successfully!');
    }
}
