<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'blog');
        $categories = Category::where('type', $type)->whereNull('parent_id')->with('subcategories')->orderBy('sort_order')->orderBy('name')->paginate(10);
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
        $categoryType = $request->input('type');
        $categoryType = is_string($categoryType) ? $categoryType : '';

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->where('type', $categoryType),
            ],
            'type' => 'required|in:blog,kb',
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('type', $categoryType),
            ],
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_featured' => 'nullable|boolean',
        ]);

        $category = new Category();
        $category->name = $validated['name'];
        $category->slug = $validated['slug'];
        $category->type = $validated['type'];
        $category->parent_id = $validated['parent_id'] ?? null;
        $category->description = $validated['description'] ?? null;
        $category->icon = $validated['icon'] ?? null;
        $category->sort_order = $validated['sort_order'] ?? 0;
        $category->is_featured = (bool) ($validated['is_featured'] ?? false);
        $category->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category created successfully!']);
        }

        return redirect()->route('categories.index', ['type' => $category->type])->with('success', 'Category created successfully!');
    }

    public function update(Request $request, Category $category)
    {
        $categoryType = $request->input('type', $category->type);
        $categoryType = is_string($categoryType) ? $categoryType : '';

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->where('type', $categoryType)->ignore($category->id),
            ],
            'type' => 'in:blog,kb',
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('type', $categoryType),
            ],
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0|max:65535',
            'is_featured' => 'nullable|boolean',
        ]);

        $category->name = $validated['name'];
        $category->slug = $validated['slug'];
        $category->type = $validated['type'] ?? $category->type;
        if ($request->exists('parent_id') && ($validated['parent_id'] ?? null) != $category->id) {
            $category->parent_id = $validated['parent_id'] ?? null;
        }
        $category->description = $validated['description'] ?? null;
        $category->icon = $validated['icon'] ?? null;
        $category->sort_order = $validated['sort_order'] ?? 0;
        $category->is_featured = (bool) ($validated['is_featured'] ?? false);
        $category->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
        }

        return redirect()->route('categories.index', ['type' => $category->type])->with('success', 'Category updated successfully!');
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
            return redirect()->route('categories.index', ['type' => $category->type])->with('error', 'Cannot delete category that has associated posts!');
        }

        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
        }

        return redirect()->route('categories.index', ['type' => $category->type])->with('success', 'Category deleted successfully!');
    }
}
