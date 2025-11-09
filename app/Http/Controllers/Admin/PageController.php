<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Support\Str;
use App\Http\Requests\Admin\PageRequest;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

// داخل store
    public function store(PageRequest $request)
    {
        $page = Page::create($request->validated());
        if ($request->hasFile('image')) {
            $page->addMediaFromRequest('image')->toMediaCollection('pages');
        }
        return redirect()->route('pages.index')
                        ->with('success', 'تم إنشاء الصفحة بنجاح ✅');
    }

    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

   // داخل update
    public function update(PageRequest $request, Page $page)
    {
               $page->update($request->validated());
 if ($request->hasFile('image')) {
            $page->addMediaFromRequest('image')->toMediaCollection('pages');
        }
        return redirect()->route('pages.index')
                        ->with('success', 'تم تحديث الصفحة بنجاح ✅');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'تم حذف الصفحة بنجاح');
    }
}
