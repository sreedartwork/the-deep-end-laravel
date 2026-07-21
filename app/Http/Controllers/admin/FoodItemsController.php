<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\FoodItem;
use App\FoodCategory;

class FoodItemsController extends Controller
{
    /**
     * Require authentication for all food-item admin routes.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ======================================================
    // Read
    // ======================================================

    /**
     * Display all food items.
     */
   public function index()
{
    $items = FoodItem::with('category')
        ->latest()
        ->paginate(10);

    return view('admin.food-items.all', [
        'items' => $items,
    ]);
}

    /**
     * Show the create form.
     */
    public function create()
    {
        $categories = FoodCategory::all();

        return view('admin/food-items/create', [
            'categories' => $categories
        ]);
    }

    // ======================================================
    // Create
    // ======================================================

    /**
     * Validate and save a new food item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:255'],

            // Price is stored as a numeric database value.
            // Currency symbols such as "$14.00" are rejected.
            'price' => ['required', 'numeric', 'min:0'],

            // Ensure the selected category actually exists.
            'category_id' => [
                'required',
                'integer',
                'exists:food_categories,id'
            ],

            'is_featured' => ['nullable', 'boolean'],
        ]);

        $item = new FoodItem();

        $item->title = $validated['title'];
        $item->description = $validated['description'];
        $item->image_url = $validated['image_url'] ?? null;
        $item->price = $validated['price'];
        $item->category_id = $validated['category_id'];

        // Checkbox returns true when checked.
        $item->is_featured = $request->has('is_featured');

        $item->save();

        return redirect('/admin/food-items')
            ->with('status', 'Food item created successfully.');
    }

    // ======================================================
    // Update
    // ======================================================

    /**
     * Show the edit form.
     */
    public function edit($id)
    {
        $item = FoodItem::findOrFail($id);
        $categories = FoodCategory::all();

        return view('admin/food-items/edit', [
            'item' => $item,
            'categories' => $categories
        ]);
    }

    /**
     * Validate and update an existing food item.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:255'],

            // Price is stored as a numeric database value.
            // Currency symbols such as "$14.00" are rejected.
            'price' => ['required', 'numeric', 'min:0'],

            // Ensure the selected category actually exists.
            'category_id' => [
                'required',
                'integer',
                'exists:food_categories,id'
            ],

            'is_featured' => ['nullable', 'boolean'],
        ]);

        $item = FoodItem::findOrFail($id);

        $item->title = $validated['title'];
        $item->description = $validated['description'];
        $item->image_url = $validated['image_url'] ?? null;
        $item->price = $validated['price'];
        $item->category_id = $validated['category_id'];

        // Checkbox returns true when checked.
        $item->is_featured = $request->has('is_featured');

        $item->save();

        return redirect('/admin/food-items')
            ->with('status', 'Food item updated successfully.');
    }

    // ======================================================
    // Delete
    // ======================================================

    /**
     * Delete a food item.
     */
    public function delete($id)
    {
        $item = FoodItem::findOrFail($id);

        $item->delete();

        return redirect('/admin/food-items')
            ->with('status', 'Food item deleted successfully.');
    }
}