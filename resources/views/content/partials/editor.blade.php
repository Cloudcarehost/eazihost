@php
    $editorInputName = $inputName ?? 'data';
    $editorInputId = $inputId ?? 'content-input';
    $editorLabel = $label ?? 'Content';
    $editorInitialContent = $initialContent ?? ($contentItem->content ?? '');
    $editorMediaEnabled = $enableMedia ?? true;
@endphp
<div data-content-editor-root data-content-media-enabled="{{ $editorMediaEnabled ? '1' : '0' }}" data-content-type="{{ $contentItem->type ?? 'blog' }}" data-media-library-url="{{ route('admin.content-media.index') }}">
    <label for="{{ $editorInputId }}" class="block text-sm font-medium text-gray-700">{{ $editorLabel }}</label>
    <textarea name="{{ $editorInputName }}" id="{{ $editorInputId }}" data-content-input class="sr-only">{{ old($editorInputName, $editorInitialContent) }}</textarea>

    <div class="content-editor-shell mt-1">
        <div data-content-toolbar class="content-editor-toolbar" role="toolbar" aria-label="Content formatting">
            <select data-content-block class="content-editor-select" aria-label="Text style">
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
            @if($editorMediaEnabled)
                <button type="button" data-command="image">Image</button>
                <button type="button" data-command="mediaLibrary">Media library</button>
                <button type="button" data-command="imageDetails">Image details</button>
            @endif
            <button type="button" data-command="table">Table</button>
            <button type="button" data-command="callout">Callout</button>
            <button type="button" data-command="step">Step</button>
            <button type="button" data-command="cta">CTA</button>
            <button type="button" data-command="video">Video</button>
            <button type="button" data-command="addRow">Add row</button>
            <button type="button" data-command="deleteRow">Delete row</button>
            <button type="button" data-command="deleteTable">Delete table</button>
            <button type="button" data-command="undo">Undo</button>
            <button type="button" data-command="redo">Redo</button>
            <button type="button" data-command="source">HTML</button>
            @if($editorMediaEnabled)
                <label class="content-editor-file-button">
                    Import DOCX
                    <input type="file" data-content-docx-picker accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" hidden>
                </label>
            @endif
        </div>
        <div data-content-editor></div>
        <textarea data-content-source class="content-editor-source hidden" aria-label="Content HTML source"></textarea>
    </div>

    @if($editorMediaEnabled)
        <input type="file" data-content-image-picker accept="image/jpeg,image/png,image/webp" hidden>
    @endif
    <div data-inline-file-inputs></div>
    <p data-content-editor-status class="mt-2 text-xs text-gray-500">{{ $editorMediaEnabled ? 'Images: JPG, PNG or WebP up to 5 MB. DOCX up to 20 MB.' : 'Use the toolbar to format the email content.' }}</p>
    @error($editorInputName)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
    @error('inline_images.*')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
