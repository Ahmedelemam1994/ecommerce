<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Http\Requests\Admin\BrandRequest;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::latest()->paginate(10);
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

// داخل store
    public function store(BrandRequest $request)
    {
        $brand = Brand::create($request->validated());
        if ($request->hasFile('image')) {
            $brand->addMediaFromRequest('image')->toMediaCollection('brands');
        }
        return redirect()->route('brands.index')
                        ->with('success', 'تم إنشاء العارض بنجاح ✅');
    }

    public function show(Brand $brand)
    {
        return view('admin.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

   // داخل update
    public function update(BrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());
        if ($request->hasFile('image')) {
            $brand->addMediaFromRequest('image')->toMediaCollection('brands');
        }
        return redirect()->route('brands.index')
                        ->with('success', 'تم تحديث العارض بنجاح ✅');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'تم حذف العارض بنجاح');
    }
}
