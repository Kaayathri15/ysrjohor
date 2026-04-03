<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Exports\VolunteersExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminVolunteerController extends Controller
{
    public function index(): View
    {
        $volunteers = Volunteer::with('preference')
            ->latest()
            ->paginate(10);

        return view('admin.volunteers.index', compact('volunteers'));
    }

    public function show(int $id): View
    {
        $volunteer = Volunteer::with('preference')->findOrFail($id);

        return view('admin.volunteers.show', compact('volunteer'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:new,active,inactive',
        ]);

        $volunteer = Volunteer::findOrFail($id);
        $volunteer->update(['status' => $validated['status']]);

        return back()->with('success', 'Status updated successfully');
    }
    public function export()
{
    return Excel::download(new VolunteersExport(), 'volunteers.xlsx');
}
}