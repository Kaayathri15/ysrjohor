<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display a page by its slug.
     */
    public function showBySlug(string $slug): View
    {
        $page = Page::published()->where('slug', $slug)->firstOrFail();
        $metaTitle = $page->meta_title ?: $page->title;
        $metaDescription = $page->meta_description ?: '';
        return view('pages.show', compact('page', 'metaTitle', 'metaDescription'));
    }
}


