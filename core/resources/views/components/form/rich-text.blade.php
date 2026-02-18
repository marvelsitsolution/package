<div @if (isset($attributes['wire:model.live']) || isset($attributes['wire:model'])) ) wire:ignore @endif>
    <div x-data="{}"
         x-init="() => tinymce.init({
                skin: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide'),
                content_css: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default'),
                selector: '#{{ $attributes['id'] }}',
                plugins: 'code anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
                toolbar: 'code undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
                setup: function (editor) {
                    editor.on('blur', function (e) {
                        @isset($attributes['wire:model.defer'])
                        $wire.set('{{ $attributes['wire:model.defer'] }}', tinymce.get('{{ $attributes['id'] }}').getContent()), true;
                        @elseif(isset($attributes['wire:model.live']))
                        $wire.$set('{{ $attributes['wire:model.live'] }}', tinymce.get('{{ $attributes['id'] }}').getContent(), true);
                        $wire.$commit();
                        @elseif(isset($attributes['wire:model']))
                        if (window.livewireVersion === 3) {
                            $wire.$set('{{ $attributes['wire:model'] }}', tinymce.get('{{ $attributes['id'] }}').getContent());
                            $wire.$commit();
                        } else {
                            $wire.set('{{ $attributes['wire:model'] }}', tinymce.get('{{ $attributes['id'] }}').getContent());
                        }
                        @endisset
                    });
                    editor.on('init', function (e) {
                        @isset($value)
                        e.target.setContent('{{ $value ?? '' }}');
                        @endisset
                    });
                }
            })">
    <textarea @isset($attributes['readonly']) readonly @endisset
        {{ isset($disabled) and ($disabled ? 'disabled' : '') }} {!! $attributes->merge([
            'class' =>
                'tiny-mce border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm',
        ]) !!}>{{ $slot ?? '' }}</textarea>
    </div>
</div>

