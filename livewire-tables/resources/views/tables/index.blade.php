<div class="relative">
    @include('livewire-tables::tables.table-loading')
    @include('livewire-tables::tables.top')
    <div class="bg-white dark:bg-gray-800 flex flex-col">
        <div class="-my-2 py-2 overflow-x-auto sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
            <div class="align-middle inline-block min-w-full overflow-hidden">
                <table class="table {{ $tableClass ?? '' }}">
                    @include('livewire-tables::tables.headers')

                    @include('livewire-tables::tables.body')
                </table>
            </div>
        </div>
    </div>
    @include('livewire-tables::tables.footer')
</div>
