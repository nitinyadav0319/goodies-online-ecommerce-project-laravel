<?php

namespace App\Http\Controllers\Backend\Appearance;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class FeaturedProductsController extends Controller
{
    # constructor
    public function __construct()
    {
        $this->middleware(['permission:homepage'])->only('index');
    }

    # Show form to select special categories
    public function index()
    {
        $categories = Category::all(); // all categories for selection
        return view('backend.pages.appearance.homepage.featuredProducts', compact('categories'));
    }
    

    # Save selected special categories
    public function store(Request $request)
    {
        $request->validate([
            'special_categories_left' => 'nullable|array',
            'special_categories_right' => 'nullable|array',
        ]);

        // save selected categories in settings
        foreach (['special_categories_left', 'special_categories_right'] as $type) {
            \updateSetting($type, json_encode($request->input($type, [])));
        }

        return back()->with('success', 'Special Categories updated successfully!');
    }
}
