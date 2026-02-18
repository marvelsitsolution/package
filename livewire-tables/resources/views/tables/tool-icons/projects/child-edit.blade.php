@can('update', $row)
<a @if($livewireVersion === 3) wire:navigate @endif
    href="{{ route('backstage.projects.' . $resource . '.edit', [$project->id, $row->id]) }}"
   class="table-tool" title="Edit {{ str($resource)->singular()->headline() }}">
    <svg xmlns="http://www.w3.org/2000/svg"
         class="h-6 w-6 inline text-sm text-teal-600 hover:text-teal-700" fill="none"
         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
    </svg>

    <span class="mx-1 sm:hidden dark:text-gray-300">
        Update
    </span>
</a>
@endcan
