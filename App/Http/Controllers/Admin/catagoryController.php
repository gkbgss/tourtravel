<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\catagory;
use App\Models\country;
class catagoryController extends Controller

{

    public function index() {
        $catagory = catagory::all();
        return view('admin.Catagory.list', compact('catagory'));
    }

    public function create() {
        return view('admin.Catagory.create');
    }

    
    public function store(Request $request) {
        $request->validate([

        ]);

        $catagory = new catagory();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/Catagory'), $imageName);
            $catagory->image = 'uploads/Catagory/' . $imageName;
        }

        
        $catagory->name = $request->name;
        $catagory->slug = $request->slug;
        
        $catagory->save();

        return redirect()->route('Catagory.index')->with('success', 'Slider added successfully.');
    }

public function update(Request $request, $id)
{
    $request->validate([

    ]);

    $catagory = catagory::findOrFail($id);

    // Update image if a new one is uploaded
    if ($request->hasFile('image')) {
        // Delete old image if it exists
        if ($catagory->image && file_exists(public_path($catagory->image))) {
            unlink(public_path($catagory->image));
        }

        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/Catagory'), $imageName);
        $catagory->image = 'uploads/Catagory/' . $imageName;
    }

        // Update other fields
        $catagory->url = $request->url;
        $catagory->heading = $request->heading;
        $catagory->para = strip_tags($request->para);

        $catagory->save();

        return redirect()->route('Catagory.index')->with('success', 'Slider updated successfully.');
}

    public function edit($id) {
        $catagory = catagory::findOrFail($id);
        return view('admin.Catagory.edit', compact('catagory'));
    }

    public function destroy($id) {
        $catagory = catagory::findOrFail($id);
        $catagory->delete();

        return redirect()->route('Catagory.index')->with('success', 'Slider deleted successfully.');
    }

}