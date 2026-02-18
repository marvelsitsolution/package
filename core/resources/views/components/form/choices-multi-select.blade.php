<div x-data='{ fields: @json($attributes) }' wire:ignore
    x-init="() => {
        function initChoices_{{ $attributes['id'] }}() {
            var choices = new Choices($refs.{{ $attributes['id'] }}, {
                itemSelectText: '{{ __('Select') }}',
                addItems: {{ isset($addItems) && $addItems ? 'true' : 'true' }},
                removeItems: {{ isset($removeItems) && $removeItems ? 'true' : 'false' }},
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
                    values = getSelectValues($refs.{{ $attributes['id'] }});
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
            var items = null;
            if (window.livewireVersion === 3) {
                items = $wire.$get('{!! $attributes['wire:model'] ?? $attributes['wire:model.live'] ?? $attributes['wire:model.defer'] !!}');
            } else {
                items = $wire.get('{!! $attributes['wire:model'] ?? $attributes['wire:model.live'] ?? $attributes['wire:model.defer'] !!}');
            }

            if(items !== null && Array.isArray(items)){
                items.forEach(function(select) {
                    choices.setChoiceByValue((select).toString());
                });
            }
        }
        function getSelectValues(select) {
          var result = [];
          var options = select && select.options;
          var opt;
          for (var i=0, iLen=options.length; i<iLen; i++) {
            opt = options[i];
            if (opt.selected) {
              result.push(opt.value || opt.text);
            }
          }
          return result;
        }
        if (window.Choices === undefined) {
            document.addEventListener('DOMContentLoaded', () => {
                initChoices_{{ $attributes['id'] }}();
            });
        } else {
            initChoices_{{ $attributes['id'] }}();
        }
	}
	">

    <select @isset($attributes['readonly']) readonly @endisset id="{{ $attributes['id'] }}" x-ref="{{ $attributes['id'] }}" multiple>
        <option value="">{{ __('Select') }}</option>
        @if(count($options)>0)
            @foreach($options as $value => $label)
                @if(isset($labelAsValue) && $labelAsValue)
                    <option value="{{ trim(strip_tags($label)) }}">{!! $label !!}</option>
                @else
                    <option value="{{ $value }}">{!! $label !!}</option>
                @endif
            @endforeach
        @endif
    </select>
</div>
