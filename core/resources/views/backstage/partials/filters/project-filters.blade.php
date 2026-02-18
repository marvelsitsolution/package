<div class="flex flex-wrap flex-col md:flex-row space-x-2 space-y-2">
    @if(auth()->user()->isSuperAdmin())
        <label class="text-sm pt-4" for="group">Group</label>
        <div class="w-full md:w-60">
            <x-core::form.choices-select id="group" wire:model="group"
                                         placeholder="All" class="w-full"
                                         :sort="true"
                                         :options="$groups"/>
        </div>
    @endif

    <label class="text-sm pt-4" for="company">Company</label>
    <div class="w-full md:w-60">
        <x-core::form.choices-select id="company_{{ $group ?? 'all' }}" wire:model="company"
                                     placeholder="All" class="w-full"
                                     :sort="true"
                                     :options="$companies"/>
    </div>
    <label class="text-sm pt-4" for="status">Status</label>
    <div class="w-full md:w-40">
        <x-core::form.choices-select id="status" wire:model="status"
                                     placeholder="All" class="w-full"
                                     :sort="false"
                                     :options="[0 => 'Closed', 1 => 'Active']"/>
    </div>
</div>
