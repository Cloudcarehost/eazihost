<div data-blog-editor-root>
    <label for="blog-content-input" class="block text-sm font-medium text-gray-700">Content</label>
    <textarea name="data" id="blog-content-input" data-blog-content-input class="sr-only">{{ old('data', $blog->content ?? '') }}</textarea>

    <div class="blog-editor-shell mt-1">
        <div data-blog-toolbar class="blog-editor-toolbar" role="toolbar" aria-label="Blog formatting">
            <select data-blog-block class="blog-editor-select" aria-label="Text style">
                <option value="paragraph">Paragraph</option>
                <option value="2">Heading 2</option>
                <option value="3">Heading 3</option>
                <option value="4">Heading 4</option>
            </select>
            <button type="button" data-command="bold"><strong>B</strong></button>
            <button type="button" data-command="italic"><em>I</em></button>
            <button type="button" data-command="underline"><u>U</u></button>
            <button type="button" data-command="strike"><s>S</s></button>
            <button type="button" data-command="bulletList">Bullets</button>
            <button type="button" data-command="orderedList">Numbers</button>
            <button type="button" data-command="blockquote">Quote</button>
            <button type="button" data-command="codeBlock">Code</button>
            <button type="button" data-command="alignLeft">Left</button>
            <button type="button" data-command="alignCenter">Center</button>
            <button type="button" data-command="alignRight">Right</button>
            <button type="button" data-command="link">Link</button>
            <button type="button" data-command="image">Image</button>
            <button type="button" data-command="imageDetails">Image details</button>
            <button type="button" data-command="table">Table</button>
            <button type="button" data-command="addRow">Add row</button>
            <button type="button" data-command="deleteRow">Delete row</button>
            <button type="button" data-command="deleteTable">Delete table</button>
            <button type="button" data-command="undo">Undo</button>
            <button type="button" data-command="redo">Redo</button>
            <button type="button" data-command="source">HTML</button>
            <label class="blog-editor-file-button">
                Import DOCX
                <input type="file" data-blog-docx-picker accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" hidden>
            </label>
        </div>
        <div data-blog-editor></div>
        <textarea data-blog-source class="blog-editor-source hidden" aria-label="Blog HTML source"></textarea>
    </div>

    <input type="file" data-blog-image-picker accept="image/jpeg,image/png,image/webp" hidden>
    <div data-inline-file-inputs></div>
    <p data-blog-editor-status class="mt-2 text-xs text-gray-500">Images: JPG, PNG or WebP up to 5 MB. DOCX up to 20 MB.</p>
    @error('data')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('inline_images.*')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
