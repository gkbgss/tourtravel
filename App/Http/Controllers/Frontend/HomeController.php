<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Theme;
use App\Models\Country;
use App\Models\Continent;
use App\Models\Category;
use App\Models\listing as ModelsListing;
use App\Models\place;
use App\Models\subTheme;
use App\Models\theme as ModelsTheme;

class HomeController extends Controller
{

   

    public function index()
    {
        return view('index', [
            'listings'  => Listing::latest()->limit(6)->get(),
            'themes'    => Theme::all(),
            'countries' => place::where('ispopuler', 1)->get(),
            'continent' => Continent::all(),
        ]);
    }

    public function package()
    {
        
        return view('package', [
            'listings'  => Listing::latest()->paginate(9),
            'themes'    => Theme::all(),
            'countries' => Country::all(),
            'continent' => Continent::all(),
        ]);
    }

    protected function packageViewData(array $data = [])
    {
        return array_merge([
            'continent' => null,
            'places'    => collect(),

            'theme'     => null,
            'subThemes' => collect(),

            'listings'  => collect(),
            'themes'    => Theme::all(),
        ], $data);
    }


    // 🔥 FILTER BY CONTINENT
    public function packagesByContinent($id)
        {
            $continent = Continent::findOrFail($id);

            $listings = Listing::where('continent_id', $id)
                ->where('status', 1)
                ->get();

            $places = Place::whereIn(
                'id',
                $listings->pluck('country_id')->unique()
            )->orderBy('name')->get();

            return view('package', $this->packageViewData([
                'continent' => $continent,
                'listings'  => $listings,
                'places'    => $places,
            ]));
        }   


    // 🔥 FILTER BY THEME
   public function packagesByTheme($id)
   {
       // Get theme
        $theme = Theme::findOrFail($id);

        // Get listings under this theme
        $listings = Listing::where('theme_id', $id)
            ->where('status', 1)
            ->get();

        // echo $l  istings;

        // Get ONLY sub-themes that have listings
        $subThemes = subTheme::whereIn(
            'id',
            $listings->pluck('sub_theme_id')->unique()
        )->orderBy('name')->get();

        // echo $subThemes;    

        return view('package', $this->packageViewData([
            'theme'     => $theme,
            'listings'  => $listings,
            'subThemes' => $subThemes,
        ]));
    }


    // 🔥 FILTER BY CATEGORY
    public function packagesByCategory($id)
    {
        return view('package', [
            'listings'  => Listing::where('category_id', $id)->paginate(9),
            'themes'    => Theme::all(),
            'countries' => Country::all(),
            'continent' => Continent::all(),
        ]);
    }

    public function packagesBycountry($id)
    {
        $listings = Listing::where('country_id', $id)
        ->where('status', 1)
        ->get();

        $places = Place::orderBy('name')->get();

        $subThemes = SubTheme::orderBy('name')->get(); // 🔥 ADD THIS

        return view('package', [
            'listings'  => $listings,
            'places'   => $places,
            'subThemes'=> $subThemes, // 🔥 PASS THIS
            'filterType'=> 'state',
            // 'statesByCountry'=>$statesByCountry
        ]);
    }
}
