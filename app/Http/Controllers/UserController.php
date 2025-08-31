<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\ClassModel;

class UserController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
         $classes = ClassModel::all(); // Fetch all classes from the database
        return view('create', compact('classes'));
         //return view('create');
    }

    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $query = $request->input('search');
        $users = Auth::user();

        if ($users->role === 'admin') {
            // Admin sees all users and can search
            $users = User::where('name', 'like', "%$query%")
                ->orWhere('role', 'like', "%$query%")
                ->orWhere('email', 'like', "%$query%")
                ->get();
        } else {
            // Regular users see only their own data
            $users = User::where('id', $users->id)->get();
        }

        return view('index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:user,admin,teacher',
            'class_id' => 'required|exists:class_models,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'class_id' => $request->class_id, // Storing class_id
        ]);
        session()->flash('success', 'Cerated Sucessfully');
        return redirect()->route('index');
    }

    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $users = User::findOrFail($id);

        // Regular users can only edit their own profile
        if (Auth::user()->id !== $users->id && Auth::user()->role !== 'admin' && Auth::user()->role !== 'teacher') {
            return redirect('/index')->with('error', 'Unauthorized access!');
        }

        return view('edit', compact('users'));
    }



    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $users = User::findOrFail($id);

        // Prevent non-admins from updating other users' details
        if (Auth::user()->id !== $users->id && Auth::user()->role !== 'admin' && Auth::user()->role !== 'teacher') {
            return redirect('/index')->with('error', 'Unauthorized action!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
        ]);

        $users->name = $request->name;
        $users->email = $request->email;

        // Allow only admin to change the role
        if (Auth::user()->role === 'admin') {
            $users->role = $request->role;
        }

        // Update password only if provided
        if ($request->filled('password')) {
            $users->password = Hash::make($request->password);
        }

        $users->save();

        return redirect('/index')->with('success', 'Profile updated successfully!');
    }


    public function destroyUder($id)
    {
        // Find the user by ID
        $user = User::findOrFail($id);

        // Delete the user
        $user->delete();

        // Redirect back with success message
        return redirect()->back()->with('success', 'User deleted successfully.');
    }




    public function home()
    {
        if (!Auth::check()) {
            return redirect('/');
        }
        $users = Auth::user(); // Get logged-in user
    return view('home', compact('users'));
    }
}
