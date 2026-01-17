<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\continent;
use App\Models\place;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlaceController extends Controller
{
    public function placeindex() {
        $places = Place::orderBy('id', 'desc')->paginate(5); // 10 per page
        return view('admin.places.list', compact('places'));
    }
    public function placecreate() {
        $continents = continent::orderBy('name')->get();
        return view('admin.places.create', compact('continents'));
    }
    public function placestore(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'continent_id' => 'required',
            'image' => 'nullable',
            'ispopuler' => 'nullable',
        ]);

        // Logic to store the place in the database would go here

        $place = new place();
        $place->name = $request->name;
        $place->slug = Str::slug($request->name);
        $place->ispopuler = $request->has('ispopuler') ? 1 : 0;
        $place->continent_id = $request->continent_id;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/places'), $imageName);
            $place->image = 'uploads/places/' . $imageName;
        }
        $place->save();
        return redirect()->route('place.index')->with('success', 'Place created successfully.');
    }

    public function placedestroy($id) {
        $place = place::findOrFail($id);
        $place->delete();
        return redirect()->route('place.index')->with('success', 'Place deleted successfully.');
    }

    public function placeedit($id) {
        $place = place::findOrFail($id);
        $continents = continent::orderBy('name')->get();
        return view('admin.places.edit', compact('place', 'continents'));
    }

    public function placeupdate(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:255',
            'continent_id' => 'required',
            'image' => 'nullable',
            'ispopuler' => 'nullable',

        ]);

        $place = place::findOrFail($id);
        $place->name = $request->name;
        $place->slug = Str::slug($request->name);
        $place->continent_id = $request->continent_id;
        $place->ispopuler = $request->has('ispopuler') ? 1 : 0;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/places'), $imageName);
            $place->image = 'uploads/places/' . $imageName;
        }
        $place->save();
        return redirect()->route('place.index')->with('success', 'Place updated successfully.');
    }

}
