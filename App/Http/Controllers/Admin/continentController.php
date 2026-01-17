<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\country;
use App\Models\continent;


class continentController extends Controller
{

    public function creates() {
            return view('admin.dashboard');
    }

    public function index() {
        $continent = continent::all();
        return view('admin.continent.list', compact('continent'));
    }

    public function create() {
        return view('admin.continent.create');
    }

    
    public function store(Request $request) {
        $request->validate([

        ]);

        $continent = new continent();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/continent'), $imageName);
            $continent->image = 'uploads/continent/' . $imageName;
        }

        if ($request->hasFile('back_image')) {
            $backImage = $request->file('back_image');
            $backImageName = time() . '_back_' . $backImage->getClientOriginalName();
            $backImage->move(public_path('uploads/continent'), $backImageName);
            $continent->back_image = 'uploads/continent/' . $backImageName;
        }
        
        $continent->name = $request->name;
        $continent->slug = $request->slug;
        
        $continent->save();

        return redirect()->route('continent.index')->with('success', 'Slider added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([

        ]);

        $continent = continent::findOrFail($id);

        // Update image if a new one is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($continent->image && file_exists(public_path($continent->image))) {
                unlink(public_path($continent->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/continent'), $imageName);
            $continent->image = 'uploads/continent/' . $imageName;
        }
        // Update back image if a new one is uploaded
        if ($request->hasFile('back_image')) {
            // Delete old back image if it exists
            if ($continent->back_image && file_exists(public_path($continent->back_image))) {
                unlink(public_path($continent->back_image));
            }

            $backImage = $request->file('back_image');
            $backImageName = time() . '_back_' . $backImage->getClientOriginalName();
            $backImage->move(public_path('uploads/continent'), $backImageName);
            $continent->back_image = 'uploads/continent/' . $backImageName;
        }

            // Update other fields
        $continent->name = $request->name;
            $continent->slug = $request->slug;

            $continent->save();

            return redirect()->route('continent.index')->with('success', 'Slider updated successfully.');
    }

    public function edit($id) {
        $continent = continent::findOrFail($id);
        return view('admin.continent.edit', compact('continent'));
    }

    public function destroy($id) {
        $continent = continent::findOrFail($id);
        $continent->delete();

        return redirect()->route('continent.index')->with('success', 'Slider deleted successfully.');
    }

}