@props([
    'id' => 'content',
    'name' => 'content',
    'label' => 'Content',
    'value' => '',
    'placeholder' => 'Write content…',
    'rows' => 10,
])

<div {{ $attributes->class('space-y-2') }}>
    <label class="admin-label" for="{{ $id }}">{{ $label }}</label>
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        class="sr-only"
        tabindex="-1"
        aria-hidden="true"
    >{{ $value }}</textarea>
    <div
        data-quill-editor
        data-quill-input="{{ $id }}"
        data-quill-placeholder="{{ $placeholder }}"
        class="quill-host"
    ></div>
    <p class="text-xs text-mist">Use the toolbar for headings, lists, links, and emphasis. HTML is saved automatically.</p>
</div>
