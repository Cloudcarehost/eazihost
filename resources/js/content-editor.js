import { Editor, Extension, Node, mergeAttributes } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import { TableKit } from '@tiptap/extension-table';

const SafeTextAlign = Extension.create({
    name: 'safeTextAlign',
    addGlobalAttributes() {
        return [{
            types: ['heading', 'paragraph'],
            attributes: {
                textAlign: {
                    default: null,
                    parseHTML: element => element.getAttribute('data-text-align'),
                    renderHTML: attributes => attributes.textAlign
                        ? { 'data-text-align': attributes.textAlign }
                        : {},
                },
            },
        }];
    },
    addCommands() {
        return {
            setTextAlign: alignment => ({ commands }) => commands.updateAttributes('paragraph', { textAlign: alignment })
                || commands.updateAttributes('heading', { textAlign: alignment }),
        };
    },
});

const ContentImage = Image.extend({
    addAttributes() {
        return {
            ...this.parent?.(),
            uploadId: {
                default: null,
                parseHTML: element => element.getAttribute('data-upload-id'),
                renderHTML: attributes => attributes.uploadId ? { 'data-upload-id': attributes.uploadId } : {},
            },
            caption: {
                default: null,
                parseHTML: element => element.getAttribute('data-caption'),
                renderHTML: attributes => attributes.caption ? { 'data-caption': attributes.caption } : {},
            },
        };
    },
    parseHTML() {
        const attributesFor = (image, caption = null) => ({
            src: image?.getAttribute('src'),
            alt: image?.getAttribute('alt'),
            title: image?.getAttribute('title'),
            width: image?.getAttribute('width'),
            height: image?.getAttribute('height'),
            uploadId: image?.getAttribute('data-upload-id'),
            caption,
        });

        return [
            {
                tag: 'figure[data-blog-image]',
                getAttrs: element => attributesFor(
                    element.querySelector('img'),
                    element.querySelector('figcaption')?.textContent?.trim() || null,
                ),
            },
            {
                tag: 'img[src]',
                getAttrs: element => attributesFor(element, element.getAttribute('data-caption')),
            },
        ];
    },
    renderHTML({ HTMLAttributes }) {
        return ['img', mergeAttributes(this.options.HTMLAttributes, HTMLAttributes)];
    },
});

const Callout = Extension.create({
    name: 'callout',
    addGlobalAttributes() {
        return [{
            types: ['blockquote'],
            attributes: {
                callout: {
                    default: null,
                    parseHTML: element => element.getAttribute('data-callout'),
                    renderHTML: attributes => attributes.callout ? { 'data-callout': attributes.callout } : {},
                },
            },
        }];
    },
});

const VideoEmbed = Node.create({
    name: 'videoEmbed', group: 'block', atom: true, draggable: true,
    addAttributes() {
        return { src: { default: null }, title: { default: 'Embedded video' } };
    },
    parseHTML() { return [{ tag: 'iframe[data-video-embed]' }]; },
    renderHTML({ HTMLAttributes }) {
        return ['iframe', mergeAttributes(HTMLAttributes, {
            'data-video-embed': '', loading: 'lazy', allowfullscreen: 'allowfullscreen',
            allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture',
            referrerpolicy: 'strict-origin-when-cross-origin',
        })];
    },
});

const imageTypes = ['image/jpeg', 'image/png', 'image/webp'];
const maxImageSize = 5 * 1024 * 1024;

export function initializeContentEditor() {
    const root = document.querySelector('[data-content-editor-root]');
    if (!root) return;

    const form = root.closest('form');
    const input = root.querySelector('[data-content-input]');
    const editorElement = root.querySelector('[data-content-editor]');
    const source = root.querySelector('[data-content-source]');
    const status = root.querySelector('[data-content-editor-status]');
    const imagePicker = root.querySelector('[data-content-image-picker]');
    const docxPicker = root.querySelector('[data-content-docx-picker]');
    const mediaEnabled = root.dataset.contentMediaEnabled !== '0';
    const pendingFiles = new Map();
    const objectUrls = new Set();
    let sourceMode = false;

    const setStatus = (message, isError = false) => {
        status.textContent = message;
        status.classList.toggle('text-red-600', isError);
        status.classList.toggle('text-gray-500', !isError);
    };

    const escapeHtml = value => String(value ?? '').replace(/[&<>'"]/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));

    const videoUrl = value => {
        try {
            const url = new URL(value);
            const host = url.hostname.toLowerCase().replace(/^www\./, '');
            if (host === 'youtu.be') return `https://www.youtube-nocookie.com/embed/${url.pathname.slice(1)}`;
            if (host === 'youtube.com' && url.pathname === '/watch' && url.searchParams.get('v')) return `https://www.youtube-nocookie.com/embed/${url.searchParams.get('v')}`;
            if (host === 'youtube.com' && url.pathname.startsWith('/embed/')) return `https://www.youtube-nocookie.com${url.pathname}`;
            if (host === 'vimeo.com' && /^\/\d+$/.test(url.pathname)) return `https://player.vimeo.com/video${url.pathname}`;
            if (host === 'player.vimeo.com' && url.pathname.startsWith('/video/')) return `https://player.vimeo.com${url.pathname}`;
        } catch (_) {}
        return null;
    };

    const registerImage = (file, alt = '') => {
        if (!imageTypes.includes(file.type) || file.size > maxImageSize) {
            throw new Error('Images must be JPG, PNG, or WebP and no larger than 5 MB.');
        }

        const id = crypto.randomUUID();
        const url = URL.createObjectURL(file);
        pendingFiles.set(id, file);
        objectUrls.add(url);
        return { id, url, alt };
    };

    const editor = new Editor({
        element: editorElement,
        content: input.value,
        extensions: [
            StarterKit.configure({ heading: { levels: [2, 3, 4] } }),
            ContentImage.configure({ allowBase64: true, HTMLAttributes: { class: 'content-inline-image' } }),
            TableKit.configure({ table: { resizable: true } }),
            SafeTextAlign, Callout, VideoEmbed,
        ],
        editorProps: {
            attributes: { class: 'content-editor-content' },
            handlePaste(view, event) {
                if (!mediaEnabled) return false;
                const files = [...(event.clipboardData?.files ?? [])].filter(file => file.type.startsWith('image/'));
                if (!files.length) return false;

                event.preventDefault();
                try {
                    files.forEach(file => {
                        const image = registerImage(file, file.name);
                        editor.chain().focus().setImage({ src: image.url, alt: image.alt, uploadId: image.id }).run();
                    });
                    setStatus(`${files.length} pasted image(s) ready to upload.`);
                } catch (error) {
                    setStatus(error.message, true);
                }
                return true;
            },
        },
        onUpdate: ({ editor: currentEditor }) => {
            input.value = currentEditor.getHTML();
        },
    });

    root.addEventListener('content-editor:insert', event => {
        const value = String(event.detail?.text ?? '');
        if (!value) return;

        if (sourceMode) {
            source.setRangeText(value, source.selectionStart, source.selectionEnd, 'end');
            source.dispatchEvent(new Event('input', { bubbles: true }));
            return;
        }

        editor.chain().focus().insertContent(value).run();
        input.value = editor.getHTML();
    });

    const openMediaLibrary = async () => {
        try {
            const response = await fetch(`${root.dataset.mediaLibraryUrl}?type=${encodeURIComponent(root.dataset.contentType || '')}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Could not load the media library.');
            const { data } = await response.json();
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/60 p-4';
            modal.innerHTML = `<div class="max-h-[80vh] w-full max-w-4xl overflow-auto rounded-2xl bg-white p-5"><div class="flex items-center justify-between gap-4"><div><h2 class="text-xl font-bold text-slate-900">Media library</h2><p class="text-sm text-slate-500">Selecting an image copies it into this article so it remains safe to reuse.</p></div><button type="button" data-close-media class="text-2xl text-slate-500">&times;</button></div><div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">${data.length ? data.map(item => `<button type="button" data-media-path="${escapeHtml(item.path)}" data-media-alt="${escapeHtml(item.alt)}" class="overflow-hidden rounded-xl border border-slate-200 text-left hover:border-primary"><img src="${escapeHtml(item.url)}" alt="" class="h-28 w-full object-cover"><span class="block truncate p-2 text-xs text-slate-600">${escapeHtml(item.content || item.alt)}</span></button>`).join('') : '<p class="col-span-full py-10 text-center text-slate-500">No reusable images yet.</p>'}</div></div>`;
            modal.addEventListener('click', event => {
                if (event.target === modal || event.target.closest('[data-close-media]')) return modal.remove();
                const button = event.target.closest('[data-media-path]');
                if (!button) return;
                editor.chain().focus().setImage({ src: button.dataset.mediaPath, alt: button.dataset.mediaAlt || '' }).run();
                input.value = editor.getHTML(); modal.remove(); setStatus('Image added from the media library. It will be copied when saved.');
            });
            document.body.appendChild(modal);
        } catch (error) { setStatus(error.message, true); }
    };

    root.querySelector('[data-content-toolbar]').addEventListener('click', event => {
        const button = event.target.closest('button[data-command]');
        if (!button) return;
        event.preventDefault();
        const command = button.dataset.command;
        const chain = editor.chain().focus();

        const commands = {
            bold: () => chain.toggleBold().run(), italic: () => chain.toggleItalic().run(),
            underline: () => chain.toggleUnderline().run(), strike: () => chain.toggleStrike().run(),
            bulletList: () => chain.toggleBulletList().run(), orderedList: () => chain.toggleOrderedList().run(),
            blockquote: () => chain.toggleBlockquote().run(), codeBlock: () => chain.toggleCodeBlock().run(),
            undo: () => chain.undo().run(), redo: () => chain.redo().run(),
            alignLeft: () => chain.updateAttributes(editor.isActive('heading') ? 'heading' : 'paragraph', { textAlign: 'left' }).run(),
            alignCenter: () => chain.updateAttributes(editor.isActive('heading') ? 'heading' : 'paragraph', { textAlign: 'center' }).run(),
            alignRight: () => chain.updateAttributes(editor.isActive('heading') ? 'heading' : 'paragraph', { textAlign: 'right' }).run(),
            link: () => {
                const previous = editor.getAttributes('link').href || '';
                const href = window.prompt('Link URL (leave empty to remove):', previous);
                if (href === null) return;
                href.trim() ? chain.extendMarkRange('link').setLink({ href: href.trim() }).run() : chain.unsetLink().run();
            },
            image: () => imagePicker.click(),
            mediaLibrary: () => openMediaLibrary(),
            callout: () => {
                const type = window.prompt('Callout type: info, warning or tip', 'info');
                if (!['info', 'warning', 'tip'].includes(type)) return;
                chain.setBlockquote().updateAttributes('blockquote', { callout: type }).run();
            },
            step: () => chain.toggleOrderedList().insertContent('Step description').run(),
            cta: () => {
                const text = window.prompt('CTA text:', 'Explore CloudCareHost');
                const href = window.prompt('CTA URL:', 'https://');
                if (!text || !href) return;
                chain.insertContent(`<p><a href="${href}">${text}</a></p>`).run();
            },
            video: () => {
                const source = window.prompt('Paste a YouTube or Vimeo URL:');
                const src = source ? videoUrl(source) : null;
                if (!src) return setStatus('Use a valid YouTube or Vimeo URL.', true);
                chain.insertContent({ type: 'videoEmbed', attrs: { src } }).run();
            },
            imageDetails: () => {
                if (!editor.isActive('image')) return setStatus('Select an image first.', true);
                const current = editor.getAttributes('image');
                const alt = window.prompt('Alternative text:', current.alt || '');
                if (alt === null) return;
                const caption = window.prompt('Caption (optional):', current.caption || '');
                if (caption === null) return;
                chain.updateAttributes('image', { alt, caption, title: caption }).run();
            },
            table: () => chain.insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run(),
            addRow: () => chain.addRowAfter().run(), deleteRow: () => chain.deleteRow().run(),
            deleteTable: () => chain.deleteTable().run(),
            source: () => {
                sourceMode = !sourceMode;
                if (sourceMode) {
                    source.value = editor.getHTML();
                } else {
                    editor.commands.setContent(source.value);
                }
                editorElement.classList.toggle('hidden', sourceMode);
                source.classList.toggle('hidden', !sourceMode);
                button.textContent = sourceMode ? 'Visual' : 'HTML';
            },
        };

        commands[command]?.();
    });

    root.querySelector('[data-content-block]').addEventListener('change', event => {
        const value = event.target.value;
        const chain = editor.chain().focus();
        value === 'paragraph' ? chain.setParagraph().run() : chain.toggleHeading({ level: Number(value) }).run();
    });

    imagePicker?.addEventListener('change', () => {
        const file = imagePicker.files?.[0];
        if (!file) return;
        try {
            const image = registerImage(file, file.name.replace(/\.[^.]+$/, ''));
            editor.chain().focus().setImage({ src: image.url, alt: image.alt, uploadId: image.id }).run();
            setStatus('Image ready to upload when the content is saved.');
        } catch (error) {
            setStatus(error.message, true);
        }
        imagePicker.value = '';
    });

    docxPicker?.addEventListener('change', async () => {
        const file = docxPicker.files?.[0];
        if (!file) return;
        if (!file.name.toLowerCase().endsWith('.docx') || file.size > 20 * 1024 * 1024) {
            setStatus('Choose a .docx file no larger than 20 MB.', true);
            docxPicker.value = '';
            return;
        }
        if (!editor.isEmpty && !window.confirm('Replace the current editor content with this DOCX?')) {
            docxPicker.value = '';
            return;
        }

        setStatus('Converting DOCX…');
        try {
            const { default: mammoth } = await import('mammoth');
            const result = await mammoth.convertToHtml(
                { arrayBuffer: await file.arrayBuffer() },
                {
                    ignoreEmptyParagraphs: false,
                    convertImage: mammoth.images.imgElement(async image => {
                        const blob = new Blob([await image.readAsArrayBuffer()], { type: image.contentType });
                        const extension = image.contentType === 'image/jpeg' ? 'jpg' : image.contentType.split('/')[1];
                        const pending = registerImage(new File([blob], `docx-image.${extension}`, { type: image.contentType }));
                        return { src: pending.url, 'data-upload-id': pending.id };
                    }),
                },
            );
            editor.commands.setContent(result.value);
            input.value = editor.getHTML();
            setStatus(result.messages.length ? `DOCX imported with ${result.messages.length} warning(s).` : 'DOCX imported successfully.');
        } catch (error) {
            setStatus(`DOCX import failed: ${error.message}`, true);
        }
        docxPicker.value = '';
    });

    form.addEventListener('submit', event => {
        if (sourceMode) editor.commands.setContent(source.value);
        input.value = editor.getHTML();
        root.querySelector('[data-inline-file-inputs]').replaceChildren();

        const parsed = new DOMParser().parseFromString(input.value, 'text/html');
        const usedIds = new Set([...parsed.querySelectorAll('[data-upload-id]')].map(node => node.dataset.uploadId));
        const container = root.querySelector('[data-inline-file-inputs]');

        for (const id of usedIds) {
            const file = pendingFiles.get(id);
            if (!file) continue;
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = `inline_images[${id}]`;
            fileInput.hidden = true;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            fileInput.files = transfer.files;
            container.appendChild(fileInput);
        }

        if (editor.isEmpty) {
            event.preventDefault();
            setStatus('Content is required.', true);
        }
    });

    window.addEventListener('beforeunload', () => objectUrls.forEach(url => URL.revokeObjectURL(url)));
}
