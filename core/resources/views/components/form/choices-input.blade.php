<div x-data='{ fields: @json($attributes)}' wire:ignore
     x-init="() => {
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
                values = event.target.value.split(',');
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

        var selected = undefined;
        if (window.livewireVersion === 3) {
            selected = $wire.$get('{!! $attributes['wire:model.live'] ?? $attributes['wire:model'] ?? $attributes['wire:model.defer'] !!}');
        } else {
            selected = $wire.get('{!! $attributes['wire:model.live'] ?? $attributes['wire:model'] ?? $attributes['wire:model.defer'] !!}');
        }

        if (selected !== undefined && selected !== null) {
	        choices.setValue(selected);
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
    <input @isset($attributes['readonly']) readonly @endisset id="{{ $id }}" class="choices-input" x-ref="{{ $attributes['id'] }}"/>
</div>
