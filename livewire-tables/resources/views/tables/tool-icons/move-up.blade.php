@if($row->sequence !== 1)
    <button wire:click="moveUp({{ $row->id }})" class="table-tool">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
             class="h-6 w-6 inline text-sm text-blue-600 hover:text-blue-700">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5"/>
        </svg>
    </button>
@endif
