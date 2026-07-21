<?php

namespace App\Http\Controllers\admin;

use App\FoodCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FoodCategoriesController extends Controller
{
    /**
     * Require authentication for all category-management routes.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a paginated list of food categories.
     */
    public function index()
    {
        $categories = FoodCategory::latest()
            ->paginate(10);

        return view('admin.food-categories.all', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show the category creation form.
     */
    public function create()
    {
        return view('admin.food-categories.create');
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['required', 'string', 'max:2048'],
        ]);

        $category = new FoodCategory();
        $category->title = $validated['title'];
        $category->description = $validated['description'];
        $category->image_url = $validated['image_url'];
        $category->save();

        return redirect('/admin/food-categories')
            ->with('status', 'Food category created successfully.');
    }

    /**
     * Show the category editing form.
     */
    public function edit($id)
    {
        $category = FoodCategory::findOrFail($id);

        return view('admin.food-categories.edit', [
            'category' => $category,
        ]);
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['required', 'string', 'max:2048'],
        ]);

        $category = FoodCategory::findOrFail($id);
        $category->title = $validated['title'];
        $category->description = $validated['description'];
        $category->image_url = $validated['image_url'];
        $category->save();

        return redirect('/admin/food-categories')
            ->with('status', 'Food category updated successfully.');
    }

    /**
     * Delete an existing category.
     */
    public function delete($id)
    {
        $category = FoodCategory::findOrFail($id);
        $category->delete();

        return redirect('/admin/food-categories')
            ->with('status', 'Food category deleted successfully.');
    }
}