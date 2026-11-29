<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function userDashboard()
    {
        $requests = MaintenanceRequest::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('requests'));
    }

    public function create()
    {
        $categories = [
            'Lab/Computer',
            'Electrical',
            'Furniture',
            'Plumbing',
            'Cleaning',
            'Other'
        ];

        return view('requests.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'category'    => ['required', 'string'],
            'urgency'     => ['required', 'in:Low,High,Very High'],
            'description' => ['required', 'string', 'min:10'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('requests', 'public');
        }

        MaintenanceRequest::create([
            'user_id'       => Auth::id(),
            'title'         => $validated['title'],
            'category'      => $validated['category'],
            'urgency'       => $validated['urgency'],
            'description'   => $validated['description'],
            'image_path'    => $imagePath,
            'status'        => 'Pending',
            'admin_remarks' => null,
        ]);

        return redirect()->route('dashboard')->with('success', 'Maintenance request submitted successfully!');
    }

    public function show($id)
    {
        $maintenanceRequest = MaintenanceRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('requests.show', compact('maintenanceRequest'));
    }
}