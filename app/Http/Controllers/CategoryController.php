<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'blog');
        $categories = Category::where('type', $type)->whereNull('parent_id')->with('subcategories')->latest()->paginate(10);
        return view('categories.index', compact('categories', 'type'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(Request $request)
    {
        $type = $request->get('type', 'blog');
        $parents = Category::where('type', $type)->whereNull('parent_id')->get();
        return view('categories.create', compact('type', 'parents'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        $type = $category->type;
        $parents = Category::where('type', $type)->whereNull('parent_id')->where('id', '!=', $category->id)->get();
        return view('categories.edit', compact('category', 'type', 'parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'type' => 'in:blog,kb',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->type = $request->type ?? 'blog';
        $category->parent_id = $request->parent_id;
        $category->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category created successfully!']);
        }

        return redirect()->route('dashboard')->with('success', 'Category created successfully!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'type' => 'in:blog,kb',
            'parent_id' => 'nullable|exists:categories,id'
        ]);

        $category->name = $request->name;
        $category->slug = $request->slug;
        $category->type = $request->type ?? 'blog';
        if ($request->parent_id != $category->id) {
            $category->parent_id = $request->parent_id;
        }
        $category->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
        }

        return redirect()->route('dashboard')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category)
    {
        // Check if category has associated blogs/kb items
        if ($category->blogs()->count() > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete category that has associated posts!'], 422);
            }
            return redirect()->route('dashboard')->with('error', 'Cannot delete category that has associated posts!');
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
        }

        return redirect()->route('dashboard')->with('success', 'Category deleted successfully!');
    }
}