<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\country;


class countryController extends Controller
{

public function creates() {
        return view('admin.dashboard');
    }

    public function index() {
        $sliders = country::all();
        return view('admin.slider.list', compact('sliders'));
    }

    public function create() {
        return view('admin.slider.create');
    }

    
    public function store(Request $request) {
        $request->validate([

        ]);

        $slider = new country();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/slider'), $imageName);
            $slider->image = 'uploads/slider/' . $imageName;
        }

        
        $slider->name = $request->name;
        $slider->slug = $request->slug;
        
        $slider->save();

        return redirect()->route('country.index')->with('success', 'Slider added successfully.');
    }

public function update(Request $request, $id)
{
    $request->validate([

    ]);

    $slider = country::findOrFail($id);

    // Update image if a new one is uploaded
    if ($request->hasFile('image')) {
        // Delete old image if it exists
        if ($slider->image && file_exists(public_path($slider->image))) {
            unlink(public_path($slider->image));
        }

        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/slider'), $imageName);
        $slider->image = 'uploads/slider/' . $imageName;
    }

        // Update other fields
        $slider->url = $request->url;
        $slider->heading = $request->heading;
        $slider->para = strip_tags($request->para);

        $slider->save();

        return redirect()->route('country.index')->with('success', 'Slider updated successfully.');
}

    public function edit($id) {
        $slider = country::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function destroy($id) {
        $slider = country::findOrFail($id);
        $slider->delete();

        return redirect()->route('country.index')->with('success', 'Slider deleted successfully.');
    }

}