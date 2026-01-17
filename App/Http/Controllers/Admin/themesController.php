<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\country;
use App\Models\subTheme;
use App\Models\theme;
use Illuminate\Support\Str;

class themesController extends Controller
{

public function creates() {
        return view('admin.dashboard');
    }

    public function index() {
        $themes = theme::all();
        return view('admin.themes.list', compact('themes'));
    }

    public function create() {
        return view('admin.themes.create');
    }

    public function store(Request $request) {
        $request->validate([

        ]);

        $themes = new theme();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/themes'), $imageName);
            $themes->image = 'uploads/themes/' . $imageName;
        }

        
        $themes->name = $request->name;
        $themes->slug = $request->slug;
        
        $themes->save();

        return redirect()->route('theme.index')->with('success', 'Slider added successfully.');
    }

public function update(Request $request, $id)
{
    $request->validate([

    ]);

    $themes = theme::findOrFail($id);

    // Update image if a new one is uploaded
    if ($request->hasFile('image')) {
        // Delete old image if it exists
        if ($themes->image && file_exists(public_path($themes->image))) {
            unlink(public_path($themes->image));
        }

        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/theme'), $imageName);
        $themes->image = 'uploads/theme/' . $imageName;
    }

        // Update other fields
        $themes->url = $request->url;
        $themes->heading = $request->heading;
        $themes->para = strip_tags($request->para);

        $themes->save();

        return redirect()->route('theme.index')->with('success', 'Slider updated successfully.');
}

    public function edit($id) {
        $themes = theme::findOrFail($id);
        return view('admin.themes.edit', compact('themes'));
    }

    public function destroy($id) {
        $themes = theme::findOrFail($id);
        $themes->delete();

        return redirect()->route('theme.index')->with('success', 'Slider deleted successfully.');
    }










    // Sub Theme Functions
    public function subthemeindex() {
        $subthemes = subTheme::all();
        return view('admin.subthemes.list',compact('subthemes'));
    }

    public function subthemecreate() {
        $themes = theme::orderBy('name')->get();
        return view('admin.subthemes.create', compact('themes'));
    }

    public function subthemestore(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'theme_id' => 'required',
            'image' => 'nullable',
        ]);

        $subthemes = new subTheme();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/subthemes'), $imageName);
            $subthemes->image = 'uploads/subthemes/' . $imageName;
        }

        
        $subthemes->name = $request->name;
        $subthemes->slug = Str::slug($request->name);
        $subthemes->theme_id = $request->theme_id;
        
        $subthemes->save();

        return redirect()->route('subtheme.index')->with('success', 'Sub Theme added successfully.');
    }


}