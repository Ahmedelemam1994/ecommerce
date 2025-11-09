<?php

namespace App\Http\Controllers;
use App\Models\Slider;
use App\Models\Category;
use App\Models\Product;
use App\Models\Page;
use App\Models\Service;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\ContractRequest;
use App\Models\Contract;
class FrontendController extends Controller
{
    public function home()
    {

        $sliders = Slider::where('status', 1)->latest()->get();
        $categories = Category::where('status', 1)->latest()->paginate(10);
        return view('frontend.index', compact('sliders','categories'));
    }

    public function about()
    {
        $page = Page::where('status', 1)->latest()->first();
        $services = Service::where('status', 1)->latest()->get();
        $brands = Brand::where('status', 1)->latest()->paginate(10);
        return view('frontend.about', compact('page','services','brands'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function contactStore(ContractRequest $request)
    {
        $data = $request->validated();
        if (auth()->check()) {
            $data['user_id'] = auth()->id();
        }else{
            $data['user_id'] = 1;
        }
        Contract::create($data);
        return redirect()->route('contact')->with('success', 'تم إضافة العقد بنجاح!');
    }
}
