<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Http\Requests\Admin\ServiceRequest;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

// داخل store
    public function store(ServiceRequest $request)
    {
        $service = Service::create($request->validated());
        if ($request->hasFile('image')) {
            $service->addMediaFromRequest('image')->toMediaCollection('services');
        }
        return redirect()->route('services.index')
                        ->with('success', 'تم إنشاء العارض بنجاح ✅');
    }

    public function show(Service $service)
    {
        return view('admin.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

   // داخل update
    public function update(ServiceRequest $request, Service $service)
    {
        $service->update($request->validated());
        if ($request->hasFile('image')) {
            $service->addMediaFromRequest('image')->toMediaCollection('services');
        }
        return redirect()->route('services.index')
                        ->with('success', 'تم تحديث العارض بنجاح ✅');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'تم حذف العارض بنجاح');
    }
}
