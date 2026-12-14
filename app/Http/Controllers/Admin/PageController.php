<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('title')->paginate(15);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->has('is_active');
        $data['show_in_footer'] = $request->has('show_in_footer');
        $data['show_in_header'] = $request->has('show_in_header');
        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function show(Page $page)
    {
        if (!$page->is_active) {
            abort(404);
        }

        return view('pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $this->validated($request, $page->id);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['is_active'] = $request->has('is_active');
        $data['show_in_footer'] = $request->has('show_in_footer');
        $data['show_in_header'] = $request->has('show_in_header');
        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted.');
    }

    private function validated(Request $request, $ignoreId = null): array
    {
        $unique = 'unique:pages,slug';
        if ($ignoreId) {
            $unique .= ',' . $ignoreId;
        }

        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|' . $unique,
            'content' => 'required|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);
    }
}
