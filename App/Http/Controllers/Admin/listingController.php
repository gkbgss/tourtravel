<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\country;
use App\Models\catagory;
use App\Models\continent;
use App\Models\listing;
use App\Models\place;
use App\Models\subTheme;
use App\Models\theme;
use Illuminate\Support\Str;


class listingController extends Controller
{

public function creates() {
        return view('admin.dashboard');
    }

    public function index() {
        $listing = listing::all();
        return view('admin.listing.list', compact('listing'));
    }


    public function create() {
    $places = place::all();
    $categories = catagory::all();
    $continent = continent::all();
    $theme = theme::all();
    $country = country::all();
    $subthemes = subTheme::all();

   return view('admin.listing.create', compact(
    'categories',
    'continent',
    'theme',
    'country',
    'places',
    'subthemes'
));
    
}

   public function store(Request $request)

{
   

    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        
    ]);

    $listing = new Listing();

    // BASIC INFO
    $listing->name = $request->name;
    $listing->slug = Str::slug($request->slug ?? $request->name);

    // LOCATION
    $listing->continent_id  = $request->continent_id;
    // $listing->continent = $request->continent; --> removed from database
    // $listing->country = $request->country;     --> removed from database
    $listing->state = $request->state;  
    $listing->destination_region = $request->destination_region;
    $listing->departure_city = $request->departure_city;

    //country  -->
    $listing->country_id  = $request->country_id;

    //Category  --> 
    $listing->category_id  = $request->category_id;

    // TOUR INFO
    $listing->theme_id = $request->theme_id;
    // $listing->theme = $request->theme;  --> removed from database
    // $listing->tour_type = $request->tour_type;  --> removed from database
    $listing->max_persons = $request->max_persons;

    // PRICING
    $listing->price = $request->price;
    $listing->compare_price = $request->compare_price;
    $listing->discount = $request->discount;

    // DURATION
    $listing->number_of_days = $request->number_of_days;
    $listing->number_of_nights = $request->number_of_nights;
    $listing->duration = $request->duration;

    // CONTENT
    $listing->description = $request->description;
    $listing->highlights = $request->highlights;
    $listing->inclusion = $request->inclusion;
    $listing->exclusion = $request->exclusion;
    $listing->policy = $request->policy;
    $listing->cancellation_policy = $request->cancellation_policy;

    // SEO
    $listing->meta_title = $request->meta_title;
    $listing->meta_description = $request->meta_description;

    // STATUS
    $listing->status = $request->status ?? 1;
    $listing->is_available = $request->is_available ?? 1;

    // MAIN IMAGE
    if ($request->hasFile('main_image')) {
        $image = $request->file('main_image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/listings'), $imageName);
        $listing->main_image = 'uploads/listings/'.$imageName;
    }

    // GALLERY IMAGES
    if ($request->hasFile('images')) {
        $gallery = [];
        foreach ($request->file('images') as $img) {
            $name = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads/listings'), $name);
            $gallery[] = 'uploads/listings/'.$name;
        }
        $listing->images = json_encode($gallery);
    }

    $listing->save();

    return redirect()->route('listing.index')->with('success', 'Listing created successfully.');
}

public function update(Request $request, $id)
{

    $listing = Listing::findOrFail($id);
    // BASIC INFO
    $listing->name = $request->name;
    $listing->slug = Str::slug($request->slug ?? $request->name);

    // LOCATION
    // $listing->continent = $request->continent; --> removed from database
    // $listing->country = $request->country;  -->removed from database
    $listing->state = $request->state;
    $listing->destination_region = $request->destination_region;
    $listing->departure_city = $request->departure_city;

    // TOUR INFO
    // $listing->theme = $request->theme;  -->removed from database
    $listing->tour_type = $request->tour_type;
    $listing->max_persons = $request->max_persons;

    // PRICING
    $listing->price = $request->price;
    $listing->compare_price = $request->compare_price;
    $listing->discount = $request->discount;
    
    // DURATION
    $listing->number_of_days = $request->number_of_days;
    $listing->number_of_nights = $request->number_of_nights;
    $listing->duration = $request->duration;

    // CONTENT
    $listing->description = $request->description;
    $listing->highlights = $request->highlights;
    $listing->inclusion = $request->inclusion;
    $listing->exclusion = $request->exclusion;
    $listing->policy = $request->policy;
    $listing->cancellation_policy = $request->cancellation_policy;

    // SEO
    $listing->meta_title = $request->meta_title;
    $listing->meta_description = $request->meta_description;

    // STATUS
    $listing->status = $request->status ?? 1;
    $listing->is_available = $request->is_available ?? 1;

    // MAIN IMAGE
    if ($request->hasFile('main_image')) {
        if ($listing->main_image && file_exists(public_path($listing->main_image))) {
            unlink(public_path($listing->main_image));
        }

        $img = $request->file('main_image');
        $name = time().'_'.$img->getClientOriginalName();
        $img->move(public_path('uploads/listings'), $name);
        $listing->main_image = 'uploads/listings/'.$name;
    }

    // GALLERY IMAGES
    if ($request->hasFile('images')) {
        $gallery = [];
        foreach ($request->file('images') as $img) {
            $name = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads/listings'), $name);
            $gallery[] = 'uploads/listings/'.$name;
        }
        $listing->images = json_encode($gallery);
    }

    $listing->save();

    return redirect()->route('listing.index')->with('success', 'Listing updated successfully.');
}

  public function edit($id)
{

  $categories = catagory::all();
    $continent = continent::all();
    $theme = theme::all();
    $country = country::all();
    $listing = Listing::findOrFail($id);

    return view('admin.listing.edit', compact(
    'categories',
    'continents',
    'themes',
    'countries'
));
    
}

public function destroy($id)
{
    $listing = Listing::findOrFail($id);

    if ($listing->main_image && file_exists(public_path($listing->main_image))) {
        unlink(public_path($listing->main_image));
    }

    $listing->delete();

    return redirect()->route('listing.index')->with('success', 'Listing deleted successfully.');
}


}