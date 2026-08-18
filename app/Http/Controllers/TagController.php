<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tags,slug',
            'type' => 'in:blog,kb'
        ]);

        $tag = new Tag();
        $tag->name = $request->name;
        $tag->slug = $request->slug;
        $tag->type = $request->type ?? 'blog';
        $tag->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tag created successfully!']);
        }

        return redirect()->route('dashboard', ['type' => 'tags'])->with('success', 'Tag created successfully!');
    }

    public function update(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tags,slug,' . $tag->id,
            'type' => 'in:blog,kb'
        ]);

        $tag->name = $request->name;
        $tag->slug = $request->slug;
        $tag->type = $request->type ?? 'blog';
        $tag->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tag updated successfully!']);
        }

        return redirect()->route('dashboard', ['type' => 'tags'])->with('success', 'Tag updated successfully!');
    }

    public function destroy(Tag $tag)
    {
        // Don't delete tags that are in use
        if ($tag->blogs()->count() > 0) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Cannot delete tag that has associated posts!'], 422);
            }
            return redirect()->route('dashboard', ['type' => 'tags'])->with('error', 'Cannot delete tag that has associated posts!');
        }

        $tag->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tag deleted successfully!']);
        }

        return redirect()->route('dashboard', ['type' => 'tags'])->with('success', 'Tag deleted successfully!');
    }
}
