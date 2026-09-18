<x-admin-layout>
    <x-slot name="header">Categories</x-slot>

    <div class="mx-auto max-w-6xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">
                    {{ $type === 'kb' ? 'Knowledge Base' : 'Blog' }} categories
                </h1>
                <p class="mt-1 text-sm text-gray-600">
                    Manage topic descriptions, icons, ordering and featured status.
                </p>
            </div>

            <div class="flex gap-3">
                <a
                    href="{{ route('categories.index', ['type' => $type === 'blog' ? 'kb' : 'blog']) }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold"
                >
                    View {{ $type === 'blog' ? 'KB' : 'Blog' }}
                </a>
                <a
                    href="{{ route('categories.create', ['type' => $type]) }}"
                    class="rounded-lg bg-primary px-4 py-2 text-sm font-bold text-white"
                >
                    Create category
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Description</th>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Featured</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <i class="{{ $category->icon ?: 'fa-solid fa-book-open' }} text-primary"></i>
                                    <div>
                                        <strong>{{ $category->name }}</strong>
                                        <p class="text-xs text-gray-500">
                                            {{ $category->slug }}
                                            @if ($category->parent_id)
                                                &middot; Subcategory
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="max-w-md px-6 py-4 text-gray-600">
                                {{ Str::limit($category->description, 100) }}
                            </td>
                            <td class="px-6 py-4">{{ $category->sort_order }}</td>
                            <td class="px-6 py-4">{{ $category->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('categories.edit', $category) }}" class="mr-4 font-semibold text-primary">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="text-red-600"
                                        onclick="return confirm('Delete this category?')"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                No categories yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($categories->hasPages())
                <div class="p-6">
                    {{ $categories->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
