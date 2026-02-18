<a @if($livewireVersion === 3) wire:navigate
   @endif href="{{ route($resource . '.show', ['model' => $model, 'log' => $row->id]) }}"
   class="table-tool">
    <i class="fas fa-eye"></i>
</a>
