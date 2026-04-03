<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display a listing of pages.
     */
    public function index(): View
    {
        $pages = Page::orderBy('sort_order')->orderByDesc('created_at')->paginate(6);
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new page.
     */
    public function create(): View
    {
        $page = new Page();
        return view('admin.pages.create', compact('page'));
    }

    /**
     * Store a newly created page in storage.
     */
    public function store(StorePageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['show_in_menu'] = (bool) ($validated['show_in_menu'] ?? false);
        $validated['is_homepage'] = (bool) ($validated['is_homepage'] ?? false);
        $page = Page::create($validated);
        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page created successfully.');
    }

    /**
     * Show the form for editing the specified page.
     */
    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified page in storage.
     */
    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $validated = $request->validated();
        $validated['show_in_menu'] = (bool) ($validated['show_in_menu'] ?? false);
        $validated['is_homepage'] = (bool) ($validated['is_homepage'] ?? false);
        $page->update($validated);
        return redirect()->route('admin.pages.edit', $page)->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the specified page from storage.
     */
    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }
}


