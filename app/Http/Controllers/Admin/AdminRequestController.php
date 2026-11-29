<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class AdminRequestController extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total'       => MaintenanceRequest::count(),
            'pending'     => MaintenanceRequest::where('status', 'Pending')->count(),
            'in_progress' => MaintenanceRequest::where('status', 'In Progress')->count(),
            'solved'      => MaintenanceRequest::where('status', 'Solved')->count(),
        ];

        $query = MaintenanceRequest::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', $searchTerm)
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', $searchTerm);
                  });
            });
        }

        $requests = $query->paginate(10)->withQueryString();

        return view('admin.dashboard', compact('requests', 'stats'));
    }

    public function show($id)
    {
        $ticket = MaintenanceRequest::with('user')->findOrFail($id);

        return view('admin.requests.show', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $ticket = MaintenanceRequest::findOrFail($id);

        $validated = $request->validate([
            'status'        => 'required|in:Pending,In Progress,Solved',
            'admin_remarks' => 'nullable|string|max:2000',
        ]);

        $ticket->update([
            'status'        => $validated['status'],
            'admin_remarks' => $validated['admin_remarks'],
        ]);

        return redirect()
            ->route('admin.requests.show', $ticket->id)
            ->with('success', "Ticket #{$ticket->id} ka status successfully update ho gaya hai.");
    }
}