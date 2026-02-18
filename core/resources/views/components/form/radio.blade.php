<div @isset($inline)class="flex flex-wrap space-x-4" @endisset>
    @foreach($options as $key => $option)
        <label class="mr-2 text-gray-800 dark:text-gray-400">
            <input @isset($attributes['readonly']) readonly @endisset type="{{ $type ?? 'radio' }}"
                   @if(isset($keyAsValue) && $keyAsValue) @checked($key === ($value ?? '')) @else @checked($option === ($value??'')) @endif
                   @if(isset($keyAsValue) && $keyAsValue) value="{{ $key }}" @else value="{{ $option }}" @endif
                {{ $attributes->except(['options', 'type']) }}
            />
            {{ $option }}
        </label>
    @endforeach
</div>
