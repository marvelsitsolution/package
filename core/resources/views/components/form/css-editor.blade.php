@props(['lang'])
<div wire:ignore x-data="{
    {{ $lang }}: @entangle($attributes->wire('model')),
    initEditor_{{ $attributes['id'] }}() {
        console.log(this.{{ $lang }});
        const cssEditor_{{ $attributes['id'] }} = window.codeEditor(document.getElementById('{{ $lang }}_editor_{{ $attributes['id'] }}'), this.{{ $lang }}, (data) => {
            this.{{ $lang }} = data;
        });
    }
 }" x-init="initEditor_{{ $attributes['id'] }}">
    <div x-ref="{{ $lang }}_editor_{{ $attributes['id'] }}" class="w-full h-96"
         id="{{ $lang }}_editor_{{ $attributes['id'] }}"></div>
</div>
