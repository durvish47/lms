@props([
    'name' => 'content',
    'label' => 'Content',
    'value' => '',
    'placeholder' => 'Write your lesson content here...',
])

<div class="space-y-2" x-data="moduleRichEditor(@js($value))" x-init="init()">
    <label for="{{ $name }}">{{ $label }}</label>

    <div class="grid gap-4 xl:grid-cols-[minmax(0,1.4fr)_minmax(320px,0.6fr)]">
        <div class="space-y-3">
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Writing Canvas</p>
                            <p class="text-xs text-slate-500">Use headings, lists, quotes, and links to structure the lesson.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-600">
                            <span class="inline-flex rounded-full bg-white px-3 py-1 shadow-sm ring-1 ring-slate-200" x-text="`${words} words`"></span>
                            <span class="inline-flex rounded-full bg-white px-3 py-1 shadow-sm ring-1 ring-slate-200" x-text="`${characters} chars`"></span>
                        </div>
                    </div>
                </div>

                <div class="rich-editor-toolbar">
                    <div class="rich-editor-toolbar-group">
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('bold')" aria-label="Bold"><span class="font-bold">B</span></button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('italic')" aria-label="Italic"><span class="italic">I</span></button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('underline')" aria-label="Underline"><span class="underline">U</span></button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('strikeThrough')" aria-label="Strikethrough"><span class="line-through">S</span></button>
                    </div>

                    <span class="mx-1 hidden h-6 w-px bg-slate-200 lg:block"></span>

                    <div class="rich-editor-toolbar-group">
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('formatBlock', 'h1')" aria-label="Heading 1">H1</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('formatBlock', 'h2')" aria-label="Heading 2">H2</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('formatBlock', 'p')" aria-label="Paragraph">P</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('formatBlock', 'pre')" aria-label="Code block">Code</button>
                    </div>

                    <span class="mx-1 hidden h-6 w-px bg-slate-200 lg:block"></span>

                    <div class="rich-editor-toolbar-group">
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('insertUnorderedList')" aria-label="Bullet list">Bullet List</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('insertOrderedList')" aria-label="Numbered list">Numbered List</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('blockquote')" aria-label="Quote">Quote</button>
                    </div>

                    <span class="mx-1 hidden h-6 w-px bg-slate-200 lg:block"></span>

                    <div class="rich-editor-toolbar-group">
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="createLink()" aria-label="Insert link">Link</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('unlink')" aria-label="Remove link">Unlink</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="openWordPicker()" aria-label="Import Word document">Import Word</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="insertHorizontalRule()" aria-label="Insert divider">Divider</button>
                    </div>

                    <span class="mx-1 hidden h-6 w-px bg-slate-200 lg:block"></span>

                    <div class="rich-editor-toolbar-group">
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('undo')" aria-label="Undo">Undo</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="format('redo')" aria-label="Redo">Redo</button>
                        <button type="button" class="rich-editor-button" x-on:mousedown.prevent x-on:click="clearFormatting()" aria-label="Clear content">Clear</button>
                    </div>
                </div>

                <div class="rich-editor-shell">
                    <div
                        x-ref="editor"
                        contenteditable="true"
                        class="rich-editor rich-editor-content"
                        data-placeholder="{{ $placeholder }}"
                        x-on:input="sync()"
                        x-on:blur="sync()"
                        x-on:keydown.meta.b.prevent="format('bold')"
                        x-on:keydown.meta.i.prevent="format('italic')"
                        x-on:keydown.meta.u.prevent="format('underline')"
                        x-on:keydown.meta.k.prevent="createLink()"
                        x-on:keydown.ctrl.b.prevent="format('bold')"
                        x-on:keydown.ctrl.i.prevent="format('italic')"
                        x-on:keydown.ctrl.u.prevent="format('underline')"
                        x-on:keydown.ctrl.k.prevent="createLink()"
                        x-on:mouseup="saveSelection()"
                        x-on:keyup="saveSelection()"
                        x-on:focus="saveSelection()"
                        x-on:click="handleEditorClick($event)"
                        role="textbox"
                        aria-multiline="true"
                        spellcheck="true"
                    ></div>
                </div>
            </div>

            <p class="text-xs text-slate-500">
                Tip: <span class="font-medium text-slate-700">Ctrl/Cmd + B</span> bold, <span class="font-medium text-slate-700">Ctrl/Cmd + I</span> italic, <span class="font-medium text-slate-700">Ctrl/Cmd + K</span> link.
            </p>

            <p x-cloak x-show="importError" class="text-xs font-medium text-rose-600" x-text="importError"></p>
        </div>

        <aside class="rich-editor-preview-panel xl:sticky xl:top-6">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Live Preview</p>
                    <p class="text-xs text-slate-500">Renders the lesson exactly as learners will see it.</p>
                </div>

                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Updating live</span>
            </div>

            <div class="max-h-[34rem] overflow-y-auto p-5">
                <div x-show="hasContent()" x-cloak class="module-content" x-html="html"></div>

                <div x-show="!hasContent()" x-cloak class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-sm text-slate-500">
                    Your preview will appear here as soon as you start writing.
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 border-t border-slate-200 px-5 py-4">
                <div class="rounded-2xl bg-slate-50 px-3 py-3 text-center">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Words</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900" x-text="words"></div>
                </div>
                <div class="rounded-2xl bg-slate-50 px-3 py-3 text-center">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Chars</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900" x-text="characters"></div>
                </div>
                <div class="rounded-2xl bg-slate-50 px-3 py-3 text-center">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Mode</div>
                    <div class="mt-1 text-lg font-semibold text-slate-900">Rich Text</div>
                </div>
            </div>
        </aside>
    </div>

    <input
        x-ref="wordInput"
        type="file"
        accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
        class="hidden"
        x-on:change="handleWordSelected($event)"
    >

    <textarea x-ref="input" name="{{ $name }}" class="hidden">{{ $value }}</textarea>
</div>
