<tbody class="bg-white dark:bg-gray-700">
@if (count($rows))
    @foreach ($rows as $key => $row)
        @php($tools = null)
        <tr wire:key="row-{{ $resource.$row->id }}">
            @foreach ($columns as $column)
                @if(isset($column['livewire_component']) && $column['livewire_component'])
                    <td class="@isset($column['className']) {{ $column['className'] }} @endisset ">
                        @livewire($column['livewire_component'], $column['livewire_data']($row), key($row->id))
                    </td>
                @elseif(isset($column['component_row']) && $column['component_row'])
                    <td class="@isset($column['className']) {{ $column['className'] }} @endisset ">
                        {!! $column['component_row'](...(array_merge($column['additional_data'] ?? [], ['row' => $row]))) !!}
                    </td>
                @elseif(isset($column['component']) && $column['component'])
                    <td class="@isset($column['className']) {{ $column['className'] }} @endisset ">
                        {!! $column['component']($row->{$column['attribute']})->render() !!}
                    </td>
                @elseif(isset($column['view_component']) && $column['view_component'])
                    <td class="@isset($column['className']) {{ $column['className'] }} @endisset ">
                        {!! \Illuminate\Support\Facades\Blade::render($column['view_component'], array_merge($column['additional_data'] ?? [], ['row' => $row])) !!}
                    </td>
                @elseif(isset($column['image-pop-up']) && $column['image-pop-up'])
                    <td class="@isset($column['className']) {{ $column['className'] }} @endisset ">
                        @livewire('backstage.contact-photo-cropper', ['contact' => $row, 'height' => $column['height'] ?? 'h-6'], key($row->id))
                    </td>
                @elseif(isset($column['tools']))
                    @php($tools = $column['tools'])
                    <td class="hidden sm:block whitespace-no-wrap text-left text-sm leading-5 font-medium @isset($column['className']) {{ $column['className'] }} @endisset ">
                        <div class="flex items-center justify-center">
                            @foreach($column['tools'] as $tool)
                                @if($tool instanceof \App\Enums\ToolType)
                                    @if(view()->exists('backstage.partials.tables.tool-icons.' . $tool->value))
                                        @includeIf('backstage.partials.tables.tool-icons.' . $tool->value)
                                    @elseif(view()->exists('core::backstage.partials.table.tool-icons.' . $tool->value))
                                        @includeIf('core::backstage.partials.table.tool-icons.' . $tool->value)
                                    @elseif(view()->exists('livewire-tables::tables.tool-icons.' . $tool->value))
                                        @includeIf('livewire-tables::tables.tool-icons.' . $tool->value)
                                    @elseif(view()->exists('frontend.partials.tables.tool-icons.' . $tool->value))
                                        @includeIf('frontend.partials.tables.tool-icons.' . $tool->value)
                                    @endif
                                @else
                                    @if(view()->exists('backstage.partials.tables.tool-icons.' . $tool))
                                        @includeIf('backstage.partials.tables.tool-icons.' . $tool)
                                    @elseif(view()->exists('core::backstage.partials.table.tool-icons.' . $tool))
                                        @includeIf('core::backstage.partials.table.tool-icons.' . $tool)
                                    @elseif(view()->exists('livewire-tables::tables.tool-icons.' . $tool))
                                        @includeIf('livewire-tables::tables.tool-icons.' . $tool)
                                    @elseif(view()->exists('frontend.partials.tables.tool-icons.' . $tool))
                                        @includeIf('frontend.partials.tables.tool-icons.' . $tool)
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </td>
                @else
                    <td class="whitespace-no-wrap text-sm leading-5 font-medium @isset($column['className']) {{ $column['className'] }} @endisset ">
                        @if (isset($column['mutator']) && is_callable($column['mutator']))
                            {!! $column['mutator']($row->{$column['attribute']}) !!}
                        @elseif (isset($column['mutator_row']) && is_callable($column['mutator_row']))
                            {!! $column['mutator_row']($row) !!}
                        @else
                            {{ $row->{$column['attribute'] ?? $column['title']} }}
                        @endif
                    </td>
                @endif
            @endforeach
        </tr>
        @isset($tools)
            <tr class="sm:hidden">
                <td class="whitespace-no-wrap text-left text-sm leading-5 font-medium @isset($column['className']) {{ $column['className'] }} @endisset"
                    colspan="{{ count($columns) - 1 }}">
                    <div class="flex items-center justify-center">
                        @foreach($column['tools'] as $tool)
                            @if($tool instanceof \App\Enums\ToolType)
                                @if(view()->exists('backstage.partials.tables.tool-icons.' . $tool->value))
                                    @includeIf('backstage.partials.tables.tool-icons.' . $tool->value)
                                @elseif(view()->exists('core::backstage.partials.table.tool-icons.' . $tool->value))
                                    @includeIf('core::backstage.partials.table.tool-icons.' . $tool->value)
                                @elseif(view()->exists('livewire-tables::tables.tool-icons.' . $tool->value))
                                    @includeIf('livewire-tables::tables.tool-icons.' . $tool->value)
                                @elseif(view()->exists('frontend.partials.tables.tool-icons.' . $tool->value))
                                    @includeIf('frontend.partials.tables.tool-icons.' . $tool->value)
                                @endif
                            @else
                                @if(view()->exists('backstage.partials.tables.tool-icons.' . $tool))
                                    @includeIf('backstage.partials.tables.tool-icons.' . $tool)
                                @elseif(view()->exists('core::backstage.partials.table.tool-icons.' . $tool))
                                    @includeIf('core::backstage.partials.table.tool-icons.' . $tool)
                                @elseif(view()->exists('livewire-tables::tables.tool-icons.' . $tool))
                                    @includeIf('livewire-tables::tables.tool-icons.' . $tool)
                                @elseif(view()->exists('frontend.partials.tables.tool-icons.' . $tool))
                                    @includeIf('frontend.partials.tables.tool-icons.' . $tool)
                                @endif
                            @endif
                        @endforeach
                    </div>
                </td>
            </tr>
        @endisset
    @endforeach
@else
    <tr>
        <td class="whitespace-no-wrap text-base leading-5 font-medium text-center py-4"
            colspan="{{ count($columns) }}">No data
        </td>
    </tr>
@endif
</tbody>
