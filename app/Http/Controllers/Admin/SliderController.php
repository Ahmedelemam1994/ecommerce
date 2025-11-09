<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Http\Requests\Admin\SliderRequest;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::latest()->paginate(10);
        return view('admin.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

// داخل store
    public function store(SliderRequest $request)
    {
        $slider = Slider::create($request->validated());
        if ($request->hasFile('image')) {
            $slider->addMediaFromRequest('image')->toMediaCollection('sliders');
        }
        return redirect()->route('sliders.index')
                        ->with('success', 'تم إنشاء العارض بنجاح ✅');
    }

    public function show(Slider $slider)
    {
        return view('admin.sliders.show', compact('slider'));
    }

    public function edit(Slider $slider)
    {
        return view('admin.sliders.edit', compact('slider'));
    }

   // داخل update
    public function update(SliderRequest $request, Slider $slider)
    {
        $slider->update($request->validated());
        if ($request->hasFile('image')) {
            $slider->addMediaFromRequest('image')->toMediaCollection('sliders');
        }
        return redirect()->route('sliders.index')
                        ->with('success', 'تم تحديث العارض بنجاح ✅');
    }

    public function destroy(Slider $slider)
    {
        $slider->delete();
        return redirect()->route('sliders.index')->with('success', 'تم حذف العارض بنجاح');
    }
}
