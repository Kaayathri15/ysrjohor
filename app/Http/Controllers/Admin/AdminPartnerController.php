<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Exports\PartnersExport;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class AdminPartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::with(['profile', 'documents'])
            ->latest()
            ->paginate(10);

        return view('admin.partners.index', compact('partners'));
    }

    public function show(int $id): View
    {
        $partner = Partner::with(['profile', 'documents'])
            ->findOrFail($id);

        return view('admin.partners.show', compact('partner'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:new,active,inactive',
        ]);

        $partner = Partner::findOrFail($id);

        if ($partner->documents) {
            $partner->documents->update([
                'status' => $validated['status'],
            ]);
        }

        return back()->with('success', 'Status updated successfully');
    }

    public function export()
    {
        return Excel::download(new PartnersExport(), 'partners.xlsx');
    }
}