<thead>
<tr>
    @foreach($columns as $column)
        <th class="table-header @isset($column['tools']) hidden sm:table-cell w-100 @endisset">
            @if( isset($column['sort']) && $column['sort'])
                <a @if($livewireVersion === 3) wire:click="sortBy('{{ $column['sort_field'] ??  $column['attribute'] ?? $column['title'] }}')" @else wire:click.prevent="sortBy('{{ $column['sort_field'] ??  $column['attribute'] ?? $column['title'] }}')" @endif role="button" href="#">
                    {{ $column['title'] ?? str($column['attribute'])->replace('_', ' ')->title() }}
                    @include('livewire-tables::tables.sort-icon', ['field' => $column['sort_field'] ?? $column['attribute'] ?? $column['title']])
                </a>
            @else
                {{ $column['title'] ?? str($column['attribute'])->replace('_', ' ')->title() }}
            @endif
        </th>
    @endforeach
</tr>
</thead>
