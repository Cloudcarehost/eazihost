<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($blog) ? 'Edit Blog Post' : 'Create New Blog Post' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="dark: overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <form method="POST" action="{{ route('blogs.update', $blog->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 gap-6">
                            <!-- Title -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 ">Title</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $blog->title ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary " required>
                                @error('title')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Type: Blog or KB -->
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700 ">Type</label>
                                <input type="hidden" name="type" value="{{ old('type', $type ?? ($blog->type ?? 'blog')) }}">
                                <select id="type" disabled class="bg-gray-100 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">
                                    <option value="blog" {{ old('type', $type ?? ($blog->type ?? 'blog')) == 'blog' ? 'selected' : '' }}>Blog</option>
                                    <option value="kb" {{ old('type', $type ?? ($blog->type ?? '')) == 'kb' ? 'selected' : '' }}>Knowledge Base (KB)</option>
                                </select>
                                @error('type')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 ">Category</label>
                                <select name="category_id" id="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary " required>
                                    <option value="">Select a category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $blog->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tags -->
                            <div>
                                <label for="tags" class="block text-sm font-medium text-gray-700 ">Tags</label>
                                <select name="tags[]" id="tags" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary h-24">
                                    @foreach($tags as $tag)
                                        <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', isset($blog) ? $blog->tags->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                                            {{ $tag->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Hold Ctrl (Windows) or Cmd (Mac) to select multiple tags.</p>
                                @error('tags')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Thumbnail -->
                            <div>
                                <label for="thumbnail" class="block text-sm font-medium text-gray-700 ">Thumbnail</label>
                                @if(isset($blog) && $blog->thumbnail)
                                    <div class="mt-2">
                                        <img src="{{ asset($blog->thumbnail) }}" alt="Current thumbnail" class="h-32 w-auto rounded-md">
                                    </div>
                                    <p class="mt-1 text-sm text-gray-500 ">Current thumbnail</p>
                                @endif
                                <input type="file" name="thumbnail" id="thumbnail" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-orange-700 :bg-orange-900 :text-gray-600 hover:file:bg-blue-100 :file:bg-orange-800">
                                @error('thumbnail')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Content -->
                            <div>
                                @if(($type ?? 'blog') === 'blog')
                                    @include('blogs.partials.editor')
                                @else
                                    <label for="editor" class="block text-sm font-medium text-gray-700">Content</label>
                                    <textarea name="data" id="editor" rows="10" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('data', $blog->content ?? '') }}</textarea>
                                    @error('data')
                                        <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                    @enderror
                                @endif
                            </div>

                            <!-- Publish Date -->
                            <div>
                                <label for="published_at" class="block text-sm font-medium text-gray-700 ">Publish Date (Leave empty to save as draft)</label>
                                <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at', isset($blog) && $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">
                                @error('published_at')
                                    <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- SEO Fields -->
                            <div class="dark: pt-4">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">SEO Settings</h3>
                                <!-- Meta Title -->
                                <div class="mb-4">
                                    <label for="meta_title" class="block text-sm font-medium text-gray-700 ">Meta Title</label>
                                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $blog->meta_title ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">
                                    @error('meta_title')
                                        <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Meta Description -->
                                <div>
                                    <label for="meta_description" class="block text-sm font-medium text-gray-700 ">Meta Description</label>
                                    <textarea name="meta_description" id="meta_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary ">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
                                    @error('meta_description')
                                        <p class="mt-2 text-sm text-primary">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <a href="{{ route('dashboard') }}" class="bg-white hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md mr-2 transition duration-300 :bg-gray-600 ">
                                    Cancel
                                </a>
                                <button type="submit" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300">
                                    {{ isset($blog) ? 'Update' : 'Create' }} Blog Post
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @if(($type ?? 'blog') !== 'blog')
    <script src="https://cdn.tiny.cloud/1/szy2syhkfm86l5x7ok2ozhwez35zwd69c9wevlyknarn27sd/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#editor',
            plugins: 'accordion advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table code help wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | accordion | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | image media | code | removeformat | help',
            menubar: 'file edit view insert format tools table help',
            height: 600,
            image_title: true,
            automatic_uploads: false,
            images_upload_handler: (blobInfo, progress) => new Promise((resolve) => {
                resolve('data:' + blobInfo.blob().type + ';base64,' + blobInfo.base64());
            }),
            file_picker_types: 'image',
            file_picker_callback: function (cb, value, meta) {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');
                input.onchange = function () {
                    var file = this.files[0];
                    var reader = new FileReader();
                    reader.onload = function () {
                        var id = 'blobid' + (new Date()).getTime();
                        var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                        var base64 = reader.result.split(',')[1];
                        var blobInfo = blobCache.create(id, file, base64);
                        blobCache.add(blobInfo);
                        cb('data:' + file.type + ';base64,' + base64, { title: file.name });
                    };
                    reader.readAsDataURL(file);
                };
                input.click();
            },
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
        });
    </script>
    @endif
</x-admin-layout>
