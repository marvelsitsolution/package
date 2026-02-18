<div x-data='{ fields: @json($attributes) }' wire:ignore x-init="() => {
    function initChoices_{{ $attributes['id'] }}() {
        let choices = new Choices($refs.{{ $attributes['id'] }}, {
        itemSelectText: '{{ __('Select') }}',
        removeItemButton: {{ isset($removeItemButton) && $removeItemButton ? 'true' : 'false' }},
        allowHTML: {{ !isset($html) || !$html ? 'false' : 'true' }},
        shouldSort: {{ ($attributes['sort'] ?? false) ? 'true' : 'false' }},
        @if(isset($attributes['disable_placeholder']) and $attributes['disable_placeholder'] === false)
        placeholder: false
        @else
        placeholder: fields.placeholder !== undefined,
        placeholderValue: fields.placeholder
        @endif
    });

    choices.passedElement.element.addEventListener(
        'change',
        function(event) {
            values = event.detail.value;
            if (fields['wire:model'] !== undefined) {
                if (window.livewireVersion === 3) {
                    $wire.$set(fields['wire:model'], values);
                    $wire.$commit();
                } else {
                    $wire.set(fields['wire:model'], values);
                }
            } else if (fields['wire:model.live'] !== undefined) {
                if (window.livewireVersion === 3) {
                    $wire.$set(fields['wire:model.live'], values, true);
                    $wire.$commit();
                } else {
                    $wire.set(fields['wire:model.live'], values, true);
                }
            } else if (fields['wire:model.defer'] !== undefined) {
                $wire.set(fields['wire:model.defer'], values, true);
            }
        },
        false,
    );
    @if(isset($attributes['wire:model.live']) || isset($attributes['wire:model']) || isset($attributes['wire:model.defer']))
    var selected = undefined;
    if (window.livewireVersion === 3) {
        selected = $wire.$get('{!! $attributes['wire:model'] ?? $attributes['wire:model.live'] ?? $attributes['wire:model.defer'] !!}');
    } else {
        selected = $wire.get('{!! $attributes['wire:model'] ?? $attributes['wire:model.live'] ?? $attributes['wire:model.defer'] !!}');
    }
    @else
    selected = '{{ $value ?? '' }}';
    @endif
    if (selected !== undefined && selected !== null) {
        choices.setChoiceByValue(selected.toString());
    }
}
if (window.Choices === undefined) {
    document.addEventListener('DOMContentLoaded', () => {
        initChoices_{{ $attributes['id'] }}();
    });
} else {
    initChoices_{{ $attributes['id'] }}();
}
}">
    <select @if(isset($disabled) && $disabled) disabled @endif @isset($attributes['readonly']) readonly
            @endisset id="{{ $id }}" class="choices-select w-full"
            @if ($attributes['multiple'] ?? false) multiple @endif
            @if (isset($attributes['name'])) name="{{ $attributes['name'] }}" @endif x-ref="{{ $attributes['id'] }}">
        <option value="">{{ __('Select') }}</option>
        @foreach ($options as $value => $label)
            @if (isset($labelAsValue) and $labelAsValue)
                <option value="{{ trim(strip_tags($label)) }}">{!! $label !!}</option>
            @else
                <option value="{{ $value }}">{!! $label !!}</option>
            @endif
        @endforeach
    </select>
</div>
