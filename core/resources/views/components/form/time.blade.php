<div
    @if(isset($attributes['wire:model']))
        x-data="timepicker_{{ $attributes['id'] }}(@entangle($attributes->wire('model')))"
    wire:ignore
    @elseif(isset($attributes['wire:model.defer']))
        x-data="timepicker_{{ $attributes['id'] }}(@entangle($attributes->wire('model.defer')).defer)"
    wire:ignore
    @elseif(isset($attributes['wire:model.live']))
        x-data="timepicker_{{ $attributes['id'] }}(@entangle($attributes->wire('model.live')).live)"
        wire:ignore
    @elseif(isset($attributes['wire:model.blur']))
        x-data="timepicker_{{ $attributes['id'] }}(@entangle($attributes->wire('model')).lazy)"
        wire:ignore
    @elseif(isset($attributes['wire:model.debounce.1000ms']))
        x-data="timepicker_{{ $attributes['id'] }}(@entangle($attributes->wire('model')).debounce)"
        wire:ignore
    @else
        x-data="timepicker_{{ $attributes['id'] }}('{{ $attributes['value'] ?? '' }}')"
    @endif
>
    <input x-ref="{{ $attributes['id'] }}" x-model="selectedTime_{{ $attributes['id'] }}"
           @isset($attributes['readonly']) readonly @endisset type="text"
        {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 rounded-md shadow-sm'])->except(['type']) }} />
</div>
@push('js')

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('timepicker_{{ $attributes['id'] }}', (model) => ({
                selectedTime_{{ $attributes['id'] }}: model,
                init() {
                    flatpickr(this.$refs.{{ $attributes['id'] }}, {
                        altInput: true,
                        altFormat: "h:i K",
                        dateFormat: "H:i",
                        noCalendar: true,
                        enableTime: true,
                        disableMobile: true
                    })
                },
                reset() {
                    this.selectedTime_{{ $attributes['id'] }} = null;
                }
            }))
        })
    </script>

@endpush
