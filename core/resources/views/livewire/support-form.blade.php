<div>
    <form wire:submit="submit">
        @if(isset($group) && isset($group->support['types']) && count($group->support['types']) > 1)
            <div class="mb-2">
                <x-label for="group_type" value="Query Type"/>
                <x-core::form.choices-select id="group_type" wire:model.live="formData.type"
                                             :label-as-value="true"
                                             :options="$group->support['types']" class="w-full p-2 mt-1"/>
                <x-input-error for="formData.type"/>
            </div>
        @else
            <div class="mb-2">
                <x-label for="group_type" value="Query Type"/>
                <x-core::form.choices-select id="group_type" wire:model.live="formData.type"
                                             :options="$types" class="w-full p-2 mt-1"/>
                <x-input-error for="formData.type"/>
            </div>
        @endif
        <div class="mb-2">
            <x-label for="name" value="Name"/>
            <x-input type="text" id="name" wire:model="formData.name" class="w-full p-2 mt-1"/>
            <x-input-error for="formData.name"/>
        </div>
        <div class="mb-2">
            <x-label for="email" value="Company Email"/>
            <x-input type="text" id="email" wire:model="formData.email" class="w-full p-2 mt-1"/>
            <x-input-error for="formData.email"/>
        </div>
        <div class="mb-2">
            <x-label for="mobile" value="Mobile"/>
            <x-input type="text" id="mobile" wire:model="formData.mobile" class="w-full p-2 mt-1"/>
            <x-input-error for="formData.mobile"/>
        </div>
        <div class="mb-2">
            <x-label for="message" value="Message"/>
            <x-core::form.textarea id="message" wire:model="formData.message" class="w-full p-2 mt-1"/>
            <x-input-error for="formData.message"/>
        </div>
        @foreach($extras as $field)
            <div class="mb-2">
                <x-label for="{{ $field }}" value="{{ str($field)->headline() }}"/>
                <x-input type="text" id="{{ $field }}" wire:model="formData.extras.{{ $field }}"
                         class="w-full p-2 mt-1"/>
                <x-input-error for="formData.extras.{{ $field }}"/>
            </div>
        @endforeach
        <div class="mb-2">
            <button type="submit" class="button">Send Message</button>
        </div>
    </form>
</div>
